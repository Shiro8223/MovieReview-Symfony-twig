<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Movie;
use App\Entity\Review;
use App\Entity\User;
use App\Enum\ReactionType;
use App\Form\ReviewType;
use App\Repository\MovieRepository;
use App\Repository\ReviewReactionRepository;
use App\Repository\ReviewRepository;
use App\Repository\WatchedFilmRepository;
use App\Security\Voter\MovieVoter;
use App\Security\Voter\ReviewVoter;
use App\Service\ReviewCardContext;
use App\Service\ReviewManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ReviewController extends AbstractController
{
    private const FEED_PER_PAGE = 5;

    public function __construct(private readonly ReviewManager $reviewManager)
    {
    }

    /**
     * Site-wide review feed (the "list reviews" core requirement), reached from the home page. Five reviews per
     * page, filterable by minimum stars and sortable; each review is shown beside its film's poster.
     */
    #[Route('/reviews', name: 'app_review_index', methods: ['GET'])]
    public function index(Request $request, ReviewRepository $reviews, ReviewCardContext $reactions, PaginatorInterface $paginator): Response
    {
        $minRating = $request->query->getInt('min');
        $minRating = $minRating >= 1 && $minRating <= 5 ? $minRating : null;
        $sort = $request->query->getString('sort', ReviewRepository::FEED_NEWEST);
        if (!\in_array($sort, ReviewRepository::FEED_SORTS, true)) {
            $sort = ReviewRepository::FEED_NEWEST;
        }
        $page = $paginator->paginate($reviews->createLatestQueryBuilder($minRating, $sort), $request->query->getInt('page', 1), self::FEED_PER_PAGE);
        $user = $this->getUser();

        return $this->render('review/index.html.twig', [
            'reviews' => $page,
            'reactions' => $reactions->summaryFor($page, $user instanceof User ? $user : null),
            'min_rating' => $minRating,
            'sort' => $sort,
        ]);
    }

    /**
     * "Write a review" (the main navigation action): pick a film you have not reviewed yet. Films you marked as
     * watched but never reviewed are offered first; a search narrows the rest; "Add a movie" covers missing films.
     */
    #[Route('/reviews/write', name: 'app_review_write', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function write(
        Request $request,
        #[CurrentUser] User $user,
        MovieRepository $movies,
        WatchedFilmRepository $watched,
        PaginatorInterface $paginator,
    ): Response {
        $q = mb_substr(trim($request->query->getString('q')), 0, 100);

        return $this->render('review/write.html.twig', [
            'q' => $q,
            'watched_unreviewed' => '' === $q ? $watched->findWatchedNotReviewed($user, 6) : [],
            'films' => $paginator->paginate($movies->createReviewableQueryBuilder($user, $q), $request->query->getInt('page', 1), 18),
        ]);
    }

    #[Route('/movies/{slug:movie}/review', name: 'app_review_new', methods: ['GET', 'POST'])]
    #[IsGranted(MovieVoter::REVIEW, subject: 'movie')]
    public function new(Request $request, Movie $movie, #[CurrentUser] User $user, ReviewRepository $reviews): Response
    {
        // One review per person per movie: send returning reviewers to their existing review.
        $existing = $reviews->findOneByMovieAndAuthor($movie, $user);
        if (null !== $existing) {
            $this->addFlash('info', 'You have already reviewed this movie, so you can update your review here.');

            return $this->redirectToRoute('app_review_edit', ['id' => $existing->getId()], Response::HTTP_SEE_OTHER);
        }

        $review = new Review($movie, $user);
        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->reviewManager->save($review);
            $this->addFlash('success', 'Thanks! Your review is live.');

            return $this->redirectToMovie($review);
        }

        return $this->render('review/new.html.twig', ['form' => $form, 'movie' => $movie]);
    }

    #[Route('/reviews/{id:review}/edit', name: 'app_review_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::EDIT, subject: 'review')]
    public function edit(Request $request, Review $review): Response
    {
        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->reviewManager->save($review);
            $this->addFlash('success', 'Review updated.');

            return $this->redirectToMovie($review);
        }

        return $this->render('review/edit.html.twig', ['form' => $form, 'review' => $review, 'movie' => $review->getMovie()]);
    }

    #[Route('/reviews/{id:review}/delete', name: 'app_review_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::DELETE, subject: 'review')]
    public function delete(Request $request, Review $review): Response
    {
        $movie = $review->getMovie();

        if ($this->isCsrfTokenValid('delete-review-'.$review->getId(), $request->getPayload()->getString('_token'))) {
            $this->reviewManager->delete($review);
            $this->addFlash('success', 'The review was deleted.');
        } else {
            $this->addFlash('danger', 'Your session expired. Please try again.');
        }

        // Back to where the delete was pressed (e.g. the profile timeline) when that is a local path.
        $redirect = $request->getPayload()->getString('redirect');
        if (str_starts_with($redirect, '/') && !str_starts_with($redirect, '//')) {
            return $this->redirect($redirect, Response::HTTP_SEE_OTHER);
        }

        return $this->redirectToRoute('app_movie_show', ['slug' => $movie->getSlug()], Response::HTTP_SEE_OTHER);
    }

    /**
     * React to a review with one of the ReactionType values (same type again removes it). Works as a
     * normal form POST (redirect back) and, progressively enhanced by reactions_controller.js, as a
     * fetch() call that receives JSON with the new per-type counts.
     */
    #[Route('/reviews/{id:review}/react', name: 'app_review_react', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::REACT, subject: 'review')]
    public function react(Request $request, Review $review, #[CurrentUser] User $user, ReviewReactionRepository $reactions): Response
    {
        $wantsJson = 'json' === $request->getPreferredFormat();
        $payload = $request->getPayload();

        if (!$this->isCsrfTokenValid('react-'.$review->getId(), $payload->getString('_token'))) {
            if ($wantsJson) {
                return $this->json(['error' => 'Invalid CSRF token.'], Response::HTTP_FORBIDDEN);
            }
            $this->addFlash('danger', 'Your session expired. Please try again.');

            return $this->redirectToMovie($review);
        }

        $type = ReactionType::tryFrom($payload->getString('type'));
        if (null === $type) {
            if ($wantsJson) {
                return $this->json(['error' => 'Unknown reaction type.'], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            $this->addFlash('danger', 'That reaction is not available.');

            return $this->redirectToMovie($review);
        }

        $mine = $this->reviewManager->react($review, $user, $type);

        if ($wantsJson) {
            return new JsonResponse([
                'mine' => $mine?->value,
                'counts' => $reactions->countsForReview($review),
                'total' => $review->getReactionCount(),
            ]);
        }

        return $this->redirectToMovie($review);
    }

    private function redirectToMovie(Review $review): Response
    {
        return $this->redirect(
            $this->generateUrl('app_movie_show', ['slug' => $review->getMovie()->getSlug()]).'#review-'.$review->getId(),
            Response::HTTP_SEE_OTHER,
        );
    }
}
