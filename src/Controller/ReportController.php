<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Contract\ModeratedReviewInterface;
use App\Entity\DirectorReview;
use App\Entity\Review;
use App\Entity\User;
use App\Enum\ReportReason;
use App\Security\Voter\ReviewVoter;
use App\Service\ModerationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * "Report" on any review: members flag it with a reason and it lands in the moderation queue.
 */
final class ReportController extends AbstractController
{
    public function __construct(private readonly ModerationService $moderation)
    {
    }

    #[Route('/reviews/{id:review}/report', name: 'app_review_report', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::REPORT, subject: 'review')]
    public function reportReview(Request $request, Review $review, #[CurrentUser] User $user): Response
    {
        $back = $this->generateUrl('app_movie_show', ['slug' => $review->getMovie()->getSlug()]).'#review-'.$review->getId();

        return $this->handle($request, $review, $user, 'report-'.$review->getId(), $back);
    }

    #[Route('/director-reviews/{id:review}/report', name: 'app_director_review_report', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(ReviewVoter::REPORT, subject: 'review')]
    public function reportDirectorReview(Request $request, DirectorReview $review, #[CurrentUser] User $user): Response
    {
        $back = $this->generateUrl('app_director_show', ['slug' => $review->getDirector()->getSlug()]).'#director-review-'.$review->getId();

        return $this->handle($request, $review, $user, 'report-director-'.$review->getId(), $back);
    }

    private function handle(Request $request, ModeratedReviewInterface $review, User $user, string $tokenId, string $back): Response
    {
        $payload = $request->getPayload();
        $reason = ReportReason::tryFrom($payload->getString('reason'));

        if (!$this->isCsrfTokenValid($tokenId, $payload->getString('_token'))) {
            $this->addFlash('danger', 'Your session expired. Please try again.');
        } elseif (null === $reason) {
            $this->addFlash('danger', 'Please choose a reason for the report.');
        } elseif ($this->moderation->report($review, $user, $reason)) {
            $this->addFlash('success', 'Thanks. A moderator will look at this review.');
        } else {
            $this->addFlash('info', 'You have already reported this review.');
        }

        return $this->redirect($back, Response::HTTP_SEE_OTHER);
    }
}
