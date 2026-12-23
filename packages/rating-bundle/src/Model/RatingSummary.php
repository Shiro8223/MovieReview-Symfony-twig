<?php

declare(strict_types=1);

namespace Awd\RatingBundle\Model;

/**
 * Immutable value object describing the ratings of one item.
 */
final class RatingSummary
{
    /**
     * @param array<int, int> $distribution star value (1..scale) => number of ratings
     */
    public function __construct(
        public readonly int $scale,
        public readonly int $count,
        public readonly float $average,
        public readonly float $weighted,
        public readonly array $distribution,
    ) {
    }

    public function isEmpty(): bool
    {
        return 0 === $this->count;
    }

    /**
     * Share of ratings with exactly $stars stars, 0-100.
     */
    public function percentageFor(int $stars): float
    {
        if (0 === $this->count) {
            return 0.0;
        }

        return 100 * ($this->distribution[$stars] ?? 0) / $this->count;
    }
}
