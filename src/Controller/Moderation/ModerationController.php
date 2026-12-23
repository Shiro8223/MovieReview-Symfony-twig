<?php

declare(strict_types=1);

namespace App\Controller\Moderation;

use App\Entity\Contract\ModeratedReviewInterface;
use App\Entity\DirectorReview;
use App\Entity\Review;
use App\Entity\User;
use App\Repository\DirectorReviewRepository;
use App\Repository\ModerationQueue;
use App\Repository\ReviewReportRepository;
use App\Repository\ReviewRepository;
use App\Security\Voter\ReviewVoter;
use App\Service\DirectorReviewManager;
use App\Service\ModerationService;
use App\Service\ReviewManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\InputBag;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Moderation dashboard for both kinds of review: a queue of reviews nobody has checked yet (reported ones
 * first, with the reasons members gave), and per review Approve (it's fine, leave the queue) or Hide.
 * The whole /moderation area is also protected by access_control (defence in depth).
 */
#[Route('/moderation')]
#[IsGranted(User::ROLE_MODERATOR)]
final class ModerationController extends AbstractController
{
    private const KINDS = ['movies', 'directors'];

    public function __construct(
        private readonly ReviewRepository $reviews,
        private readonly DirectorReviewRepository $directorReviews,
    ) {
    }

    #[Route('', name: 'app_moderation_index', methods: ['GET'])]
    public function index(Request $request, ReviewReportRepository $reports, PaginatorInterface $paginator): Response
    {
        $filter = $request->query->getString('filter', ModerationQueue::QUEUE);
        if (!\in_array($filter, ModerationQueue::FILTERS, true)) {
            $filter = ModerationQueue::QUEUE;
        }
        $kind = $request->query->getString('kind', 'movies');
        if (!\in_array($kind, self::KINDS, true)) {
            $kind = 'movies';
        }
        $repository = 'directors' === $kind ? $this->directorReviews : $this->reviews;
        $page = $paginator->paginate($repository->createModerationQueryBuilder($filter), $request->query->getInt('page', 1), 15);

        return $this->render('moderation/index.html.twig', [
            'reviews' => $page,
            'reasons' => $reports->openReasonsFor($page),
            'filter' => $filter,
            'filters' => ModerationQueue::FILTERS,
            'kind' => $kind,
            'counts' => [
                'movies' => ['queue' => $this->reviews->countForModeration(ModerationQueue::QUEUE), 'reported' => $this->reviews->countForModeration(ModerationQueue::REPORTED)],
                'directors' => ['queue' => $this->directorReviews->countForModeration(ModerationQueue::QUEUE), 'reported' => $this->directorReviews->countForModeration(ModerationQueue::REPORTED)],
            ],
        ]);
    }

    #[Route('/reviews/{id:review}/approve', name: 'app_moderation_approve', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::MODERATE, subject: 'review')]
    public function approve(Request $request, Review $review, ModerationService $moderation): Response
    {
        return $this->applyApproval($request, $review, 'approve-'.$review->getId(), $moderation);
    }

    #[Route('/director-reviews/{id:review}/approve', name: 'app_moderation_director_approve', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::MODERATE, subject: 'review')]
    public function approveDirectorReview(Request $request, DirectorReview $review, ModerationService $moderation): Response
    {
        return $this->applyApproval($request, $review, 'approve-director-'.$review->getId(), $moderation);
    }

    #[Route('/reviews/{id:review}/visibility', name: 'app_moderation_visibility', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::MODERATE, subject: 'review')]
    public function toggleVisibility(Request $request, Review $review, ReviewManager $reviewManager): Response
    {
        return $this->applyVisibility(
            $request,
            $review,
            'moderate-'.$review->getId(),
            static fn (bool $hidden, ?string $note) => $reviewManager->setHidden($review, $hidden, $note),
            'It no longer counts towards the movie\'s rating.',
        );
    }

    #[Route('/director-reviews/{id:review}/visibility', name: 'app_moderation_director_visibility', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::MODERATE, subject: 'review')]
    public function toggleDirectorVisibility(Request $request, DirectorReview $review, DirectorReviewManager $manager): Response
    {
        return $this->applyVisibility(
            $request,
            $review,
            'moderate-director-'.$review->getId(),
            static fn (bool $hidden, ?string $note) => $manager->setHidden($review, $hidden, $note),
            'It no longer counts towards the director\'s rating.',
        );
    }

    private function applyApproval(Request $request, ModeratedReviewInterface $review, string $tokenId, ModerationService $moderation): Response
    {
        /** @var InputBag<string> $payload */
        $payload = $request->getPayload();
        if ($this->isCsrfTokenValid($tokenId, $payload->getString('_token'))) {
            $moderation->approve($review);
            $this->addFlash('success', 'Marked as OK. It has left the queue; a new report will bring it back.');
        } else {
            $this->addFlash('danger', 'Your session expired. Please try again.');
        }

        return $this->back($payload);
    }

    /**
     * Shared hide/restore flow: CSRF check, toggle, flash, safe redirect back.
     *
     * @param callable(bool, ?string): void $setHidden
     */
    private function applyVisibility(Request $request, ModeratedReviewInterface $review, string $tokenId, callable $setHidden, string $hiddenEffect): Response
    {
        /** @var InputBag<string> $payload */
        $payload = $request->getPayload();

        if (!$this->isCsrfTokenValid($tokenId, $payload->getString('_token'))) {
            $this->addFlash('danger', 'Your session expired. Please try again.');
        } elseif ($review->isHidden()) {
            $setHidden(false, null);
            $this->addFlash('success', 'Review restored and visible again.');
        } else {
            $note = mb_substr(trim($payload->getString('note')), 0, 255);
            $setHidden(true, '' !== $note ? $note : 'Breaks the community guidelines.');
            $this->addFlash('success', 'Review hidden. '.$hiddenEffect);
        }

        return $this->back($payload);
    }

    /**
     * Back to where the moderator was; only local paths are followed (open-redirect protection).
     *
     * @param InputBag<string> $payload
     */
    private function back(InputBag $payload): Response
    {
        $redirect = $payload->getString('redirect');

        return str_starts_with($redirect, '/') && !str_starts_with($redirect, '//')
            ? $this->redirect($redirect, Response::HTTP_SEE_OTHER)
            : $this->redirectToRoute('app_moderation_index', [], Response::HTTP_SEE_OTHER);
    }
}
