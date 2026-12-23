<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Person;
use App\Repository\DirectorReviewRepository;
use App\Repository\PersonRepository;
use Awd\RatingBundle\Calculator\RatingCalculator;
use Awd\RatingBundle\Model\RatingSummary;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Director-level numbers: how members rate the director (DirectorReview) next to how they rated
 * the director's films (Movie's cached averages).
 *
 * The ranking reuses the awd/rating-bundle Bayesian calculator unchanged, with the mean of all
 * director reviews as the prior, so one enthusiastic review cannot put a director at the top.
 */
final class DirectorStatistics implements ResetInterface
{
    public const SORT_NAME = 'name';
    public const SORT_TOP = 'top';
    public const SORT_REVIEWED = 'reviews';
    public const SORT_FILMS = 'films';
    /** Same order and wording as the film sorts (MovieSearchCriteria::SORTS), so both lists behave alike. */
    public const SORTS = [
        'Top rated' => self::SORT_TOP,
        'Most reviewed' => self::SORT_REVIEWED,
        'Most films' => self::SORT_FILMS,
        'Name A-Z' => self::SORT_NAME,
    ];
    public const DEFAULT_SORT = self::SORT_TOP;

    private ?float $priorMean = null;

    public function __construct(
        private readonly PersonRepository $people,
        private readonly DirectorReviewRepository $directorReviews,
        private readonly RatingCalculator $calculator,
    ) {
    }

    /**
     * Every director with film and director-review aggregates, sorted.
     *
     * @return list<array{person: Person, films: int, filmAverage: float|null, filmReviews: int, reviewCount: int, reviewAverage: float|null, weighted: float}>
     */
    public function directory(string $sort = self::DEFAULT_SORT): array
    {
        $reviewStats = $this->directorReviews->statsByDirector();

        $rows = [];
        foreach ($this->people->findDirectorsWithFilmStats() as $row) {
            $stats = $reviewStats[(int) $row['person']->getId()] ?? null;
            $rows[] = $row + [
                'reviewCount' => $stats['count'] ?? 0,
                'reviewAverage' => $stats['average'] ?? null,
                // Unreviewed directors rank last (0), not at the prior mean, mirroring the film ranking.
                'weighted' => null === $stats ? 0.0 : $this->calculator->weightedRating($stats['average'], $stats['count'], $this->priorMean()),
            ];
        }

        usort($rows, match ($sort) {
            self::SORT_TOP => static fn (array $a, array $b): int => [$b['weighted'], $b['reviewCount']] <=> [$a['weighted'], $a['reviewCount']],
            self::SORT_REVIEWED => static fn (array $a, array $b): int => [$b['reviewCount'], $b['weighted']] <=> [$a['reviewCount'], $a['weighted']],
            self::SORT_FILMS => static fn (array $a, array $b): int => [$b['films'], (string) $a['person']->getName()] <=> [$a['films'], (string) $b['person']->getName()],
            default => static fn (array $a, array $b): int => strcasecmp((string) $a['person']->getName(), (string) $b['person']->getName()),
        });

        return $rows;
    }

    public function summaryFor(Person $director): RatingSummary
    {
        return $this->calculator->summarise($this->directorReviews->visibleRatingsFor($director), $this->priorMean());
    }

    /**
     * Mean audience rating of the director's reviewed films (null when none has reviews yet).
     */
    public function filmAverage(Person $director): ?float
    {
        $averages = [];
        foreach ($director->getDirectedMovies() as $movie) {
            if (null !== $movie->getAverageRating() && $movie->getReviewCount() > 0) {
                $averages[] = $movie->getAverageRating();
            }
        }

        return [] === $averages ? null : array_sum($averages) / \count($averages);
    }

    public function priorMean(): float
    {
        return $this->priorMean ??= $this->directorReviews->globalAverage() ?? $this->calculator->defaultPriorMean();
    }

    public function reset(): void
    {
        $this->priorMean = null;
    }
}
