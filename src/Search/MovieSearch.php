<?php

declare(strict_types=1);

namespace App\Search;

use App\Entity\Genre;
use App\Entity\Movie;
use App\Repository\MovieRepository;
use App\Service\RatingStatistics;
use Doctrine\ORM\QueryBuilder;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;

/**
 * Faceted movie search.
 *
 * Every filter is applied as a WHERE condition (to-many filters as sub-queries) so the main query has no
 * to-many joins: pagination stays exact and the database can sort by the weighted rating directly.
 *
 * Genres drill down: selected genres combine with AND ("Drama AND War"), and the genre counts are taken
 * from the current results, so after ticking Drama only genres that occur alongside Drama remain on offer,
 * each with the number of Drama films that also carry it.
 *
 * The other facets (rating, running time, decade) follow the e-commerce convention instead: their counts
 * take every OTHER active filter into account but not their own selection, so choosing a decade doesn't
 * make the other decades drop to zero.
 */
final class MovieSearch
{
    private const FILTER_NONE = '';
    private const FILTER_QUERY = 'q';
    private const FILTER_GENRES = 'genres';
    private const FILTER_DECADE = 'decade';
    private const FILTER_RATING = 'rating';
    private const FILTER_RUNTIME = 'runtime';

    public function __construct(
        private readonly MovieRepository $movies,
        private readonly PaginatorInterface $paginator,
        private readonly RatingStatistics $ratingStatistics,
    ) {
    }

    /**
     * @return PaginationInterface<int, Movie>
     */
    public function search(MovieSearchCriteria $criteria, int $page, int $perPage = 12): PaginationInterface
    {
        $qb = $this->movies->createListingQueryBuilder();
        $this->applyFilters($qb, $criteria);
        $this->applySort($qb, $criteria->sort);

        /** @var PaginationInterface<int, Movie> $pagination */
        $pagination = $this->paginator->paginate($qb, max(1, $page), $perPage, ['distinct' => false]);

        /** @var list<Movie> $items */
        $items = iterator_to_array($pagination->getItems(), false);
        $this->movies->preloadGenres($items);

        return $pagination;
    }

    /**
     * @return array{
     *     genres: list<array{slug: string, name: string, count: int}>,
     *     decades: array<int, int>,
     *     ratings: array<int, int>,
     *     runtimes: array<int, int>
     * }
     */
    public function facets(MovieSearchCriteria $criteria): array
    {
        return [
            'genres' => $this->genreFacet($criteria),
            'decades' => $this->decadeFacet($criteria),
            'ratings' => $this->ratingFacet($criteria),
            'runtimes' => $this->runtimeFacet($criteria),
        ];
    }

    /**
     * @param list<string> $skip filters NOT to apply (used for facet counts)
     */
    private function applyFilters(QueryBuilder $qb, MovieSearchCriteria $c, array $skip = []): void
    {
        $q = null === $c->q ? '' : mb_strtolower(trim($c->q));
        if ('' !== $q && !\in_array(self::FILTER_QUERY, $skip, true)) {
            // Title, director, or any cast member.
            $qb->andWhere(
                'LOWER(m.title) LIKE :q OR LOWER(d.name) LIKE :q OR m.id IN ('
                .'SELECT mq.id FROM '.Movie::class.' mq JOIN mq.cast cq WHERE LOWER(cq.name) LIKE :q)'
            )->setParameter('q', '%'.addcslashes($q, '%_').'%');
        }

        if (!$c->genres->isEmpty() && !\in_array(self::FILTER_GENRES, $skip, true)) {
            // Drill-down: the film must carry EVERY selected genre ("Drama AND War"); one sub-query per genre.
            foreach (array_values($c->genres->toArray()) as $n => $genre) {
                $qb->andWhere(\sprintf('m.id IN (SELECT mg%1$d.id FROM %2$s mg%1$d JOIN mg%1$d.genres gg%1$d WHERE gg%1$d.id = :genre%1$d)', $n, Movie::class))
                    ->setParameter('genre'.$n, $genre->getId());
            }
        }

        if (null !== $c->decade && !\in_array(self::FILTER_DECADE, $skip, true)) {
            $qb->andWhere('m.releaseYear BETWEEN :decadeStart AND :decadeEnd')
                ->setParameter('decadeStart', $c->decade)
                ->setParameter('decadeEnd', $c->decade + 9);
        }

        if (null !== $c->rating && !\in_array(self::FILTER_RATING, $skip, true)) {
            $qb->andWhere('m.averageRating >= :minRating')->setParameter('minRating', $c->rating);
        }

        $runtime = $c->runtimeBounds();
        if (null !== $runtime && !\in_array(self::FILTER_RUNTIME, $skip, true)) {
            [$min, $max] = $runtime;
            $qb->andWhere('m.runningTime >= :rtMin')->setParameter('rtMin', $min);
            if (null !== $max) {
                $qb->andWhere('m.runningTime <= :rtMax')->setParameter('rtMax', $max);
            }
        }
    }

    private function applySort(QueryBuilder $qb, string $sort): void
    {
        match ($sort) {
            MovieSearchCriteria::SORT_NEWEST => $qb->orderBy('m.createdAt', 'DESC'),
            MovieSearchCriteria::SORT_RELEASE => $qb->orderBy('m.releaseYear', 'DESC'),
            MovieSearchCriteria::SORT_TITLE => $qb->orderBy('m.title', 'ASC'),
            MovieSearchCriteria::SORT_MOST_REVIEWED => $qb->orderBy('m.reviewCount', 'DESC'),
            default => $this->movies
                ->addWeightedScore($qb, $this->ratingStatistics->confidenceThreshold(), $this->ratingStatistics->priorMean())
                ->orderBy('weightedScore', 'DESC')
                ->addOrderBy('m.reviewCount', 'DESC'),
        };
        $qb->addOrderBy('m.id', 'DESC'); // deterministic order => stable pagination
    }

    private function facetQueryBuilder(MovieSearchCriteria $criteria, string $skip): QueryBuilder
    {
        $qb = $this->movies->createQueryBuilder('m')->innerJoin('m.director', 'd');
        $this->applyFilters($qb, $criteria, [$skip]);

        return $qb;
    }

    /**
     * Genre counts within the CURRENT results (every filter applied, including the selected genres): a genre
     * appears only if some of the matching films carry it, so the list narrows as genres are ticked.
     *
     * @return list<array{slug: string, name: string, count: int}>
     */
    private function genreFacet(MovieSearchCriteria $criteria): array
    {
        /** @var list<array{slug: string, name: string, cnt: int|string}> $rows */
        $rows = $this->facetQueryBuilder($criteria, self::FILTER_NONE)
            ->select('g.slug AS slug', 'g.name AS name', 'COUNT(DISTINCT m.id) AS cnt')
            ->innerJoin('m.genres', 'g')
            ->groupBy('g.id')
            ->addGroupBy('g.slug')
            ->addGroupBy('g.name')
            ->orderBy('g.name', 'ASC')
            ->getQuery()
            ->getArrayResult();

        return array_map(static fn (array $r): array => ['slug' => $r['slug'], 'name' => $r['name'], 'count' => (int) $r['cnt']], $rows);
    }

    /**
     * @return array<int, int> decade => count, newest first
     */
    private function decadeFacet(MovieSearchCriteria $criteria): array
    {
        /** @var list<array{yr: int|string, cnt: int|string}> $rows */
        $rows = $this->facetQueryBuilder($criteria, self::FILTER_DECADE)
            ->select('m.releaseYear AS yr', 'COUNT(m.id) AS cnt')
            ->groupBy('m.releaseYear')
            ->getQuery()
            ->getArrayResult();

        // DQL has no FLOOR(); bucketing ~100 year rows in PHP is cheaper than a custom DQL function.
        $decades = [];
        foreach ($rows as $row) {
            $decade = intdiv((int) $row['yr'], 10) * 10;
            $decades[$decade] = ($decades[$decade] ?? 0) + (int) $row['cnt'];
        }
        krsort($decades);

        return $decades;
    }

    /**
     * @return array<int, int> minimum stars => count of movies at or above it
     */
    private function ratingFacet(MovieSearchCriteria $criteria): array
    {
        $qb = $this->facetQueryBuilder($criteria, self::FILTER_RATING);
        $selects = [];
        foreach (MovieSearchCriteria::MIN_RATINGS as $stars) {
            $selects[] = \sprintf('SUM(CASE WHEN m.averageRating >= %1$d THEN 1 ELSE 0 END) AS r%1$d', $stars);
        }
        /** @var array<string, int|string|null> $row */
        $row = $qb->select($selects)->getQuery()->getSingleResult();

        $counts = [];
        foreach (MovieSearchCriteria::MIN_RATINGS as $stars) {
            $counts[$stars] = (int) ($row['r'.$stars] ?? 0);
        }

        return $counts;
    }

    /**
     * Histogram for the running-time slider: films per 30-minute band (0-29, 30-59, ...), with the last band
     * collecting everything from (slider max - step) upwards. Ignores the running-time filter itself.
     *
     * @return array<int, int> band start in minutes => count
     */
    private function runtimeFacet(MovieSearchCriteria $criteria): array
    {
        $step = MovieSearchCriteria::RUNTIME_STEP;
        $last = MovieSearchCriteria::RUNTIME_SLIDER_MAX - $step;
        $selects = [];
        for ($start = 0; $start <= $last; $start += $step) {
            $condition = $start === $last
                ? \sprintf('m.runningTime >= %d', $start)
                : \sprintf('m.runningTime >= %d AND m.runningTime < %d', $start, $start + $step);
            $selects[] = \sprintf('SUM(CASE WHEN %s THEN 1 ELSE 0 END) AS rt_%d', $condition, $start);
        }
        /** @var array<string, int|string|null> $row */
        $row = $this->facetQueryBuilder($criteria, self::FILTER_RUNTIME)->select($selects)->getQuery()->getSingleResult();

        $counts = [];
        for ($start = 0; $start <= $last; $start += $step) {
            $counts[$start] = (int) ($row['rt_'.$start] ?? 0);
        }

        return $counts;
    }
}
