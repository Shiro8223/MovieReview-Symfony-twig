<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Review;
use App\Entity\User;
use App\Repository\ReviewReactionRepository;
use App\Repository\ReviewReportRepository;

/**
 * Everything a list of review cards needs about the viewer, in a fixed number of queries whatever the list
 * length: reaction counts, the viewer's own reaction, and which reviews the viewer has already reported.
 */
final class ReviewCardContext
{
    public function __construct(
        private readonly ReviewReactionRepository $reactions,
        private readonly ReviewReportRepository $reports,
    ) {
    }

    /**
     * @param iterable<Review> $reviews
     *
     * @return array{counts: array<int, array<string, int>>, mine: array<int, string>, reported: array<int, true>}
     */
    public function summaryFor(iterable $reviews, ?User $viewer): array
    {
        $list = \is_array($reviews) ? $reviews : iterator_to_array($reviews, false);

        return $this->reactions->summaryFor($list, $viewer) + [
            'reported' => null !== $viewer ? $this->reports->reportedBy($viewer, $list) : [],
        ];
    }
}
