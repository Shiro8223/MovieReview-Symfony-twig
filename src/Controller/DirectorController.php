<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\DirectorReview;
use App\Entity\Person;
use App\Entity\User;
use App\Form\DirectorReviewType;
use App\Repository\DirectorReviewRepository;
use App\Repository\ReviewReportRepository;
use App\Security\Voter\ReviewVoter;
use App\Service\DirectorReviewManager;
use App\Service\DirectorStatistics;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Directors as first-class pages: a directory, a profile per director (filmography, collaborators,
 * film ratings next to director ratings) and reviews of the director's work.
 */
final class DirectorController extends AbstractController
{
    public function __construct(
        private readonly DirectorReviewManager $manager,
        private readonly DirectorStatistics $statistics,
    ) {
    }

    #[Route('/directors', name: 'app_director_index', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $sort = $request->query->getString('sort', DirectorStatistics::DEFAULT_SORT);
        if (!\in_array($sort, DirectorStatistics::SORTS, true)) {
            $sort = DirectorStatistics::DEFAULT_SORT;
        }

        return $this->render('director/index.html.twig', [
            'directors' => $this->statistics->directory($sort),
            'sort' => $sort,
        ]);
    }

    #[Route('/directors/{slug:director}', name: 'app_director_show', methods: ['GET'])]
    public function show(
        Person $director,
        Request $request,
        DirectorReviewRepository $reviews,
        ReviewReportRepository $reports,
        PaginatorInterface $paginator,
        #[CurrentUser] ?User $user = null,
    ): Response {
        $this->assertIsDirector($director);
        $page = $paginator->paginate(
            $reviews->createForDirectorQueryBuilder($director, $this->isGranted(User::ROLE_MODERATOR), $user),
            $request->query->getInt('page', 1),
            6,
        );

        return $this->render('director/show.html.twig', [
            'director' => $director,
            'reviews' => $page,
            'reported_ids' => null !== $user ? $reports->reportedBy($user, $page) : [],
            'summary' => $this->statistics->summaryFor($director),
            'film_average' => $this->statistics->filmAverage($director),
            'my_review' => null !== $user ? $reviews->findOneByDirectorAndAuthor($director, $user) : null,
        ]);
    }

    #[Route('/directors/{slug:director}/review', name: 'app_director_review_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, Person $director, #[CurrentUser] User $user, DirectorReviewRepository $reviews): Response
    {
        $this->assertIsDirector($director);

        $existing = $reviews->findOneByDirectorAndAuthor($director, $user);
        if (null !== $existing) {
            $this->addFlash('info', 'You have already reviewed this director, so you can update your review here.');

            return $this->redirectToRoute('app_director_review_edit', ['id' => $existing->getId()], Response::HTTP_SEE_OTHER);
        }

        $review = new DirectorReview($director, $user);
        $form = $this->createForm(DirectorReviewType::class, $review, ['director' => $director]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->manager->save($review);
            $this->addFlash('success', 'Thanks! Your director review is live.');

            return $this->redirectToDirector($review);
        }

        return $this->render('director/review_form.html.twig', ['form' => $form, 'director' => $director, 'review' => null]);
    }

    #[Route('/director-reviews/{id:review}/edit', name: 'app_director_review_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::EDIT, subject: 'review')]
    public function edit(Request $request, DirectorReview $review): Response
    {
        $form = $this->createForm(DirectorReviewType::class, $review, ['director' => $review->getDirector()]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->manager->save($review);
            $this->addFlash('success', 'Director review updated.');

            return $this->redirectToDirector($review);
        }

        return $this->render('director/review_form.html.twig', ['form' => $form, 'director' => $review->getDirector(), 'review' => $review]);
    }

    #[Route('/director-reviews/{id:review}/delete', name: 'app_director_review_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::DELETE, subject: 'review')]
    public function delete(Request $request, DirectorReview $review): Response
    {
        $director = $review->getDirector();

        if ($this->isCsrfTokenValid('delete-director-review-'.$review->getId(), $request->getPayload()->getString('_token'))) {
            $this->manager->delete($review);
            $this->addFlash('success', 'The director review was deleted.');
        } else {
            $this->addFlash('danger', 'Your session expired. Please try again.');
        }

        // Back to where the delete was pressed (e.g. the profile timeline) when that is a local path.
        $redirect = $request->getPayload()->getString('redirect');
        if (str_starts_with($redirect, '/') && !str_starts_with($redirect, '//')) {
            return $this->redirect($redirect, Response::HTTP_SEE_OTHER);
        }

        return $this->redirectToRoute('app_director_show', ['slug' => $director->getSlug()], Response::HTTP_SEE_OTHER);
    }

    private function assertIsDirector(Person $person): void
    {
        if (!$person->isDirector()) {
            throw new NotFoundHttpException(\sprintf('"%s" has not directed any film on this site.', $person->getName()));
        }
    }

    private function redirectToDirector(DirectorReview $review): Response
    {
        return $this->redirect(
            $this->generateUrl('app_director_show', ['slug' => $review->getDirector()->getSlug()]).'#director-review-'.$review->getId(),
            Response::HTTP_SEE_OTHER,
        );
    }
}
