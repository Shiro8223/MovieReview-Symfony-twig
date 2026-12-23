<?php

declare(strict_types=1);

namespace Awd\RatingBundle\Calculator;

use Awd\RatingBundle\Model\RatingSummary;

/**
 * Pure, framework-independent rating maths.
 *
 * The weighted rating is the Bayesian average popularised by IMDb's Top-250 list:
 *
 *     WR = (v / (v + m)) * R  +  (m / (v + m)) * C
 *
 *   R = the item's own mean rating      v = number of votes for the item
 *   m = confidence threshold (config)   C = prior mean (site-wide mean, or config fallback)
 *
 * Items with few votes are pulled towards C, so a single 5-star review cannot outrank a film
 * with a hundred 4.6-star reviews.
 */
final class RatingCalculator
{
    public function __construct(
        private readonly int $scale = 5,
        private readonly int $confidenceThreshold = 3,
        private readonly ?float $priorMean = null,
    ) {
        if ($scale < 1) {
            throw new \InvalidArgumentException('The rating scale must be at least 1.');
        }
        if ($confidenceThreshold < 0) {
            throw new \InvalidArgumentException('The confidence threshold cannot be negative.');
        }
    }

    public function getScale(): int
    {
        return $this->scale;
    }

    public function getConfidenceThreshold(): int
    {
        return $this->confidenceThreshold;
    }

    public function isValid(int|float $rating): bool
    {
        return $rating >= 1 && $rating <= $this->scale;
    }

    /**
     * Prior mean used when the caller does not supply one: configured value, else scale midpoint.
     */
    public function defaultPriorMean(): float
    {
        return $this->priorMean ?? ($this->scale + 1) / 2;
    }

    public function weightedRating(float $average, int $votes, ?float $priorMean = null): float
    {
        $c = $priorMean ?? $this->defaultPriorMean();
        $m = $this->confidenceThreshold;

        if ($votes <= 0) {
            return $c;
        }

        return ($votes / ($votes + $m)) * $average + ($m / ($votes + $m)) * $c;
    }

    /**
     * Builds a full summary (count, mean, weighted mean, per-star histogram) from raw ratings.
     *
     * @param iterable<int|float> $ratings
     */
    public function summarise(iterable $ratings, ?float $priorMean = null): RatingSummary
    {
        $distribution = array_fill(1, $this->scale, 0);
        $sum = 0.0;
        $count = 0;

        foreach ($ratings as $rating) {
            if (!$this->isValid($rating)) {
                throw new \InvalidArgumentException(\sprintf('Rating %s is outside the 1..%d scale.', (string) $rating, $this->scale));
            }
            ++$distribution[(int) round($rating)];
            $sum += $rating;
            ++$count;
        }

        $average = $count > 0 ? $sum / $count : 0.0;

        return new RatingSummary(
            scale: $this->scale,
            count: $count,
            average: $average,
            weighted: $this->weightedRating($average, $count, $priorMean),
            distribution: $distribution,
        );
    }

    /**
     * Splits a value into full/half/empty star counts for rendering, rounding to the nearest half.
     *
     * @return array{full: int, half: int, empty: int}
     */
    public function starParts(float $value): array
    {
        $value = max(0.0, min((float) $this->scale, $value));
        $rounded = round($value * 2) / 2;
        $full = (int) floor($rounded);
        $half = ($rounded - $full) >= 0.5 ? 1 : 0;

        return ['full' => $full, 'half' => $half, 'empty' => $this->scale - $full - $half];
    }
}
