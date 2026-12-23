<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Movie;
use App\Entity\User;
use App\Form\MovieSearchType;
use App\Form\MovieType;
use App\Repository\PersonRepository;
use App\Repository\ReviewRepository;
use App\Repository\WatchedFilmRepository;
use App\Search\MovieSearch;
use App\Search\MovieSearchCriteria;
use App\Security\Voter\MovieVoter;
use App\Service\DirectorStatistics;
use App\Service\ImageUploader;
use App\Service\RatingStatistics;
use App\Service\ReviewCardContext;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/movies')]
final class MovieController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ImageUploader $imageUploader,
    ) {
    }

    /**
     * Browse + faceted search. Everything is in the query string, so results can be bookmarked/shared.
     */
    #[Route('', name: 'app_movie_index', methods: ['GET'])]
    public function index(
        Request $request,
        MovieSearch $movieSearch,
        #[Autowire('%app.movies_per_page%')] int $perPage,
    ): Response {
        $criteria = new MovieSearchCriteria();
        $form = $this->createForm(MovieSearchType::class, $criteria);
        $form->handleRequest($request);

        // A hand-edited, invalid URL (e.g. ?rating=9) falls back to an unfiltered search instead of failing.
        // A fresh, unsubmitted form is created so the page renders normally (200, no error state).
        if ($form->isSubmitted() && !$form->isValid()) {
            $criteria = new MovieSearchCriteria();
            $form = $this->createForm(MovieSearchType::class, $criteria);
        }

        return $this->render('movie/index.html.twig', [
            'form' => $form,
            'criteria' => $criteria,
            'movies' => $movieSearch->search($criteria, $request->query->getInt('page', 1), $perPage),
            'facets' => $movieSearch->facets($criteria),
        ]);
    }

    /**
     * Add a movie that is not on the site yet (intermediate requirement). Afterwards the user is taken
     * straight to the review form for it.
     */
    #[Route('/new', name: 'app_movie_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, #[CurrentUser] User $user, PersonRepository $people): Response
    {
        $movie = new Movie();
        $movie->setTitle($request->query->getString('title')); // pre-filled from "can't find it? add it"

        $form = $this->createForm(MovieType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $this->handlePosterUpload($form, $movie)) {
            $movie->setAddedBy($user);
            $this->entityManager->persist($movie);
            $this->entityManager->flush();

            $this->addFlash('success', \sprintf('"%s" has been added. Now tell everyone what you thought of it!', $movie->getTitle()));

            return $this->redirectToRoute('app_review_new', ['slug' => $movie->getSlug()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/new.html.twig', [
            'form' => $form,
            'people' => $people->findAllNames(),
        ]);
    }

    #[Route('/{slug:movie}', name: 'app_movie_show', methods: ['GET'])]
    public function show(
        Movie $movie,
        Request $request,
        ReviewRepository $reviews,
        ReviewCardContext $reactions,
        RatingStatistics $ratingStatistics,
        DirectorStatistics $directorStatistics,
        WatchedFilmRepository $watched,
        PaginatorInterface $paginator,
        #[Autowire('%app.reviews_per_page%')] int $perPage,
    ): Response {
        $director = $movie->getDirector();
        $user = $this->getUser();
        $viewer = $user instanceof User ? $user : null;

        $sort = $request->query->getString('sort', ReviewRepository::SORT_REACTIONS);
        if (!\in_array($sort, ReviewRepository::SORTS, true)) {
            $sort = ReviewRepository::SORT_REACTIONS;
        }

        $pagination = $paginator->paginate(
            $reviews->createForMovieQueryBuilder($movie, $sort, $this->isGranted(User::ROLE_MODERATOR), $viewer),
            $request->query->getInt('page', 1),
            $perPage,
        );

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
            'reviews' => $pagination,
            'sort' => $sort,
            'summary' => $ratingStatistics->summaryFor($movie),
            'weighted_rating' => $ratingStatistics->weightedRating($movie),
            'my_review' => null !== $viewer ? $reviews->findOneByMovieAndAuthor($movie, $viewer) : null,
            'reactions' => $reactions->summaryFor($pagination, $viewer),
            'director_summary' => null !== $director ? $directorStatistics->summaryFor($director) : null,
            'has_watched' => null !== $viewer && $watched->hasWatched($viewer, $movie),
        ]);
    }

    #[Route('/{slug:movie}/edit', name: 'app_movie_edit', methods: ['GET', 'POST'])]
    #[IsGranted(MovieVoter::EDIT, subject: 'movie')]
    public function edit(Request $request, Movie $movie, PersonRepository $people): Response
    {
        $form = $this->createForm(MovieType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $this->handlePosterUpload($form, $movie)) {
            $this->entityManager->flush();
            $this->addFlash('success', 'Movie details updated.');

            return $this->redirectToRoute('app_movie_show', ['slug' => $movie->getSlug()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/edit.html.twig', [
            'movie' => $movie,
            'form' => $form,
            'people' => $people->findAllNames(),
        ]);
    }

    #[Route('/{slug:movie}/delete', name: 'app_movie_delete', methods: ['POST'])]
    #[IsGranted(MovieVoter::DELETE, subject: 'movie')]
    public function delete(Request $request, Movie $movie): Response
    {
        if (!$this->isCsrfTokenValid('delete-movie-'.$movie->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Your session expired. Please try again.');

            return $this->redirectToRoute('app_movie_show', ['slug' => $movie->getSlug()], Response::HTTP_SEE_OTHER);
        }

        $title = $movie->getTitle();
        $poster = $movie->getPosterFilename();

        $this->entityManager->remove($movie); // reviews and their reactions go with it (orphanRemoval + ON DELETE CASCADE)
        $this->entityManager->flush();
        $this->imageUploader->remove($poster);

        $this->addFlash('success', \sprintf('"%s" and its reviews were deleted.', $title));

        return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
    }

    /**
     * Stores an uploaded poster (if any). Returns false - with a form error - when the file could not be saved,
     * so the user sees a message instead of an exception page.
     *
     * @param FormInterface<Movie> $form
     */
    private function handlePosterUpload(FormInterface $form, Movie $movie): bool
    {
        $file = $form->get('posterFile')->getData();
        if (!$file instanceof UploadedFile) {
            return true;
        }

        try {
            $movie->setPosterFilename($this->imageUploader->replace($movie->getPosterFilename(), $file, ImageUploader::POSTERS));
        } catch (FileException) {
            $form->get('posterFile')->addError(new FormError('The image could not be saved. Please try again.'));

            return false;
        }

        return true;
    }
}
