<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Movie;
use App\Entity\Review;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Review>
 */
class ReviewRepository extends ServiceEntityRepository
{
    public const SORT_REACTIONS = 'reactions';
    public const SORT_NEWEST = 'newest';
    public const SORT_HIGHEST = 'highest';
    public const SORT_LOWEST = 'lowest';
    public const SORTS = [
        'Most reactions' => self::SORT_REACTIONS,
        'Newest' => self::SORT_NEWEST,
        'Highest rated' => self::SORT_HIGHEST,
        'Lowest rated' => self::SORT_LOWEST,
    ];

    /** Sorts for the site-wide review feed (/reviews). */
    public const FEED_NEWEST = 'newest';
    public const FEED_REACTIONS = 'reactions';
    public const FEED_HIGHEST = 'highest';
    public const FEED_SORTS = [
        'Newest' => self::FEED_NEWEST,
        'Most reactions' => self::FEED_REACTIONS,
        'Highest rated' => self::FEED_HIGHEST,
    ];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    /** Mean of all visible reviews site-wide ("C" in the weighted rating), null when there are none. */
    public function globalAverage(): ?float
    {
        $avg = $this->createQueryBuilder('r')
            ->select('AVG(r.rating)')
            ->where('r.hidden = false')
            ->getQuery()
            ->getSingleScalarResult();

        return null === $avg ? null : (float) $avg;
    }

    /**
     * @return array{count: int, average: float|null}
     */
    public function statsForMovie(Movie $movie): array
    {
        /** @var array{cnt: int|string, avg: float|string|null} $row */
        $row = $this->createQueryBuilder('r')
            ->select('COUNT(r.id) AS cnt', 'AVG(r.rating) AS avg')
            ->where('r.movie = :movie')
            ->andWhere('r.hidden = false')
            ->setParameter('movie', $movie)
            ->getQuery()
            ->getSingleResult();

        return [
            'count' => (int) $row['cnt'],
            'average' => null === $row['avg'] ? null : (float) $row['avg'],
        ];
    }

    /**
     * @return list<int>
     */
    public function visibleRatingsForMovie(Movie $movie): array
    {
        $rows = $this->createQueryBuilder('r')
            ->select('r.rating')
            ->where('r.movie = :movie')
            ->andWhere('r.hidden = false')
            ->setParameter('movie', $movie)
            ->getQuery()
            ->getSingleColumnResult();

        return array_values(array_map('intval', $rows));
    }

    /**
     * Reviews shown on a movie page. Hidden reviews are visible only to moderators and to their own author.
     */
    public function createForMovieQueryBuilder(Movie $movie, string $sort, bool $includeHidden, ?User $viewer): QueryBuilder
    {
        $qb = $this->createQueryBuilder('r')
            ->addSelect('a')
            ->innerJoin('r.author', 'a')
            ->where('r.movie = :movie')
            ->setParameter('movie', $movie);

        if (!$includeHidden) {
            if (null !== $viewer) {
                $qb->andWhere('r.hidden = false OR r.author = :viewer')->setParameter('viewer', $viewer);
            } else {
                $qb->andWhere('r.hidden = false');
            }
        }

        return $this->applySort($qb, $sort);
    }

    /**
     * Site-wide review feed, optionally only reviews with at least $minRating stars.
     * $sort is one of the FEED_SORTS values; anything else falls back to newest first.
     */
    public function createLatestQueryBuilder(?int $minRating = null, string $sort = self::FEED_NEWEST): QueryBuilder
    {
        $qb = $this->createQueryBuilder('r')
            ->addSelect('a', 'm')
            ->innerJoin('r.author', 'a')
            ->innerJoin('r.movie', 'm')
            ->where('r.hidden = false');

        match ($sort) {
            self::FEED_REACTIONS => $qb->orderBy('r.reactionCount', 'DESC')->addOrderBy('r.createdAt', 'DESC'),
            self::FEED_HIGHEST => $qb->orderBy('r.rating', 'DESC')->addOrderBy('r.createdAt', 'DESC'),
            default => $qb->orderBy('r.createdAt', 'DESC'),
        };
        $qb->addOrderBy('r.id', 'DESC');

        if (null !== $minRating) {
            $qb->andWhere('r.rating >= :minRating')->setParameter('minRating', $minRating);
        }

        return $qb;
    }

    /**
     * @return list<Review>
     */
    public function findLatestVisible(int $limit): array
    {
        /** @var list<Review> $result */
        $result = $this->createLatestQueryBuilder()->setMaxResults($limit)->getQuery()->getResult();

        return $result;
    }

    public function createByAuthorQueryBuilder(User $author, bool $includeHidden): QueryBuilder
    {
        $qb = $this->createQueryBuilder('r')
            ->addSelect('m')
            ->innerJoin('r.movie', 'm')
            ->where('r.author = :author')
            ->setParameter('author', $author)
            ->orderBy('r.createdAt', 'DESC');

        if (!$includeHidden) {
            $qb->andWhere('r.hidden = false');
        }

        return $qb;
    }

    /** Moderation dashboard list for one of the ModerationQueue filters. */
    public function createModerationQueryBuilder(string $filter): QueryBuilder
    {
        $qb = $this->createQueryBuilder('r')
            ->addSelect('a', 'm')
            ->innerJoin('r.author', 'a')
            ->innerJoin('r.movie', 'm');

        return ModerationQueue::apply($qb, 'r', $filter);
    }

    public function countForModeration(string $filter): int
    {
        return ModerationQueue::count($this->createQueryBuilder('r'), 'r', $filter);
    }

    /**
     * The author's reviews of the given films, keyed by movie id (one query for a whole profile page).
     *
     * @param iterable<Movie> $movies
     *
     * @return array<int, Review>
     */
    public function findByAuthorForMovies(User $author, iterable $movies, bool $includeHidden): array
    {
        $ids = [];
        foreach ($movies as $movie) {
            $ids[] = $movie->getId();
        }
        if ([] === $ids) {
            return [];
        }

        $qb = $this->createQueryBuilder('r')
            ->where('r.author = :author')
            ->andWhere('r.movie IN (:ids)')
            ->setParameter('author', $author)
            ->setParameter('ids', $ids);
        if (!$includeHidden) {
            $qb->andWhere('r.hidden = false');
        }

        $byMovie = [];
        /** @var Review $review */
        foreach ($qb->getQuery()->getResult() as $review) {
            $byMovie[(int) $review->getMovie()->getId()] = $review;
        }

        return $byMovie;
    }

    public function findOneByMovieAndAuthor(Movie $movie, User $author): ?Review
    {
        return $this->findOneBy(['movie' => $movie, 'author' => $author]);
    }

    public function countVisible(): int
    {
        return (int) $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.hidden = false')
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function applySort(QueryBuilder $qb, string $sort): QueryBuilder
    {
        return match ($sort) {
            self::SORT_NEWEST => $qb->orderBy('r.createdAt', 'DESC'),
            self::SORT_HIGHEST => $qb->orderBy('r.rating', 'DESC')->addOrderBy('r.reactionCount', 'DESC'),
            self::SORT_LOWEST => $qb->orderBy('r.rating', 'ASC')->addOrderBy('r.reactionCount', 'DESC'),
            default => $qb->orderBy('r.reactionCount', 'DESC')->addOrderBy('r.createdAt', 'DESC'),
        };
    }
}
