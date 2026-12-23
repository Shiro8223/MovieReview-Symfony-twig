<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Contract\ModeratedReviewInterface;
use App\Entity\ReviewReport;
use App\Entity\User;
use App\Enum\ReportReason;
use App\Repository\ReviewReportRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Reporting and approval for both kinds of review.
 *
 *  report():  a member flags a review; it goes (back) into the moderation queue, even if it was approved.
 *  approve(): a moderator confirms it is fine; it leaves the queue and its open reports count as resolved.
 * Hiding/restoring stays in ReviewManager / DirectorReviewManager because it also changes ratings.
 */
final class ModerationService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ReviewReportRepository $reports,
    ) {
    }

    /** Returns false when this member had already reported the review (nothing changes). */
    public function report(ModeratedReviewInterface $review, User $reporter, ReportReason $reason): bool
    {
        if ($this->reports->hasReported($reporter, $review)) {
            return false;
        }

        $this->entityManager->persist(new ReviewReport($review, $reporter, $reason));
        $review->registerReport();
        $this->entityManager->flush();

        return true;
    }

    public function approve(ModeratedReviewInterface $review): void
    {
        $review->approve();
        $this->entityManager->flush();
    }
}
