<?php

declare(strict_types=1);

namespace App\Twig;

use App\Repository\DirectorReviewRepository;
use App\Repository\ModerationQueue;
use App\Repository\ReviewRepository;
use Twig\Extension\RuntimeExtensionInterface;

/**
 * Lazy Twig runtime (only built when a template calls the function, i.e. for moderators): number of
 * reported reviews awaiting a decision, shown as a badge on "Moderation queue" in the profile menu.
 */
final class ModerationRuntime implements RuntimeExtensionInterface
{
    public function __construct(
        private readonly ReviewRepository $reviews,
        private readonly DirectorReviewRepository $directorReviews,
    ) {
    }

    public function reportedCount(): int
    {
        return $this->reviews->countForModeration(ModerationQueue::REPORTED)
            + $this->directorReviews->countForModeration(ModerationQueue::REPORTED);
    }
}
