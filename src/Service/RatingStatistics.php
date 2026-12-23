<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Movie;
use App\Repository\ReviewRepository;
use Awd\RatingBundle\Calculator\RatingCalculator;
use Awd\RatingBundle\Model\RatingSummary;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Glue between the application's data and the reusable awd/rating-bundle calculator:
 * the bundle knows the maths, this service knows where the numbers come from.
 *
 * Implements ResetInterface so the memoised site mean is cleared between requests in long-running
 * runtimes (FrankenPHP worker mode, Messenger consumers...).
 */
final class RatingStatistics implements ResetInterface
{
    private ?float $priorMean = null;

    public function __construct(
        private readonly ReviewRepository $reviews,
        private readonly RatingCalculator $calculator,
    ) {
    }

    /** "C": the mean of every visible review on the site (memoised for the request). */
    public function priorMean(): float
    {
        return $this->priorMean ??= $this->reviews->globalAverage() ?? $this->calculator->defaultPriorMean();
    }

    /** "m": how many reviews a film needs before its own mean dominates (bundle config). */
    public function confidenceThreshold(): int
    {
        return $this->calculator->getConfidenceThreshold();
    }

    public function weightedRating(Movie $movie): float
    {
        return $this->calculator->weightedRating((float) $movie->getAverageRating(), $movie->getReviewCount(), $this->priorMean());
    }

    public function summaryFor(Movie $movie): RatingSummary
    {
        return $this->calculator->summarise($this->reviews->visibleRatingsForMovie($movie), $this->priorMean());
    }

    public function reset(): void
    {
        $this->priorMean = null;
    }
}
