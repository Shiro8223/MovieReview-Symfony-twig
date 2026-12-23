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
 * @extends ServiceEntityRepository<Movie>
 */
class MovieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Movie::class);
    }

    /**
     * Base query used by listings: the director is fetch-joined (to-one, so pagination-safe).
     */
    public function createListingQueryBuilder(string $alias = 'm'): QueryBuilder
    {
        return $this->createQueryBuilder($alias)
            ->addSelect('d')
            ->innerJoin($alias.'.director', 'd');
    }

    /**
     * Adds a HIDDEN "weightedScore" column implementing the Bayesian weighted rating in SQL
     * (same formula as Awd\RatingBundle\Calculator\RatingCalculator::weightedRating), so the
     * database can sort by it before pagination.
     *
     * Unreviewed films score 0 rather than the prior C: for *ranking* purposes a film with no
     * reviews is "unranked", and must not outrank films whose real reviews fall below the site mean.
     *
     * @param int   $m confidence threshold
     * @param float $c prior mean (site-wide average)
     */
    public function addWeightedScore(QueryBuilder $qb, int $m, float $c, string $alias = 'm'): QueryBuilder
    {
        $expr = \sprintf(
            'CASE WHEN %1$s.reviewCount = 0 THEN 0 '
            .'ELSE ((%1$s.reviewCount * 1.0) / (%1$s.reviewCount + :wr_m)) * %1$s.averageRating '
            .'+ ((:wr_m * 1.0) / (%1$s.reviewCount + :wr_m)) * :wr_c END',
            $alias,
        );

        return $qb->addSelect('('.$expr.') AS HIDDEN weightedScore')
            ->setParameter('wr_m', $m)
            ->setParameter('wr_c', $c);
    }

    /**
     * @return list<Movie>
     */
    public function findTopRated(int $limit, int $m, float $c): array
    {
        $qb = $this->createListingQueryBuilder()
            ->andWhere('m.reviewCount > 0')
            ->orderBy('weightedScore', 'DESC')
            ->addOrderBy('m.reviewCount', 'DESC')
            ->setMaxResults($limit);

        /** @var list<Movie> $result */
        $result = $this->addWeightedScore($qb, $m, $c)->getQuery()->getResult();

        return $result;
    }

    /**
     * @return list<Movie>
     */
    public function findRecentlyAdded(int $limit): array
    {
        /** @var list<Movie> $result */
        $result = $this->createListingQueryBuilder()
            ->orderBy('m.createdAt', 'DESC')
            ->addOrderBy('m.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return $result;
    }

    /**
     * Loads the genres of many movies in ONE query (instead of one lazy-load per card).
     * Doctrine's identity map then fills each Movie::$genres collection.
     *
     * @param iterable<Movie> $movies
     */
    public function preloadGenres(iterable $movies): void
    {
        $ids = [];
        foreach ($movies as $movie) {
            $ids[] = $movie->getId();
        }
        if ([] === $ids) {
            return;
        }

        $this->createQueryBuilder('m')
            ->select('m', 'g')
            ->leftJoin('m.genres', 'g')
            ->where('m.id IN (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()
            ->getResult();
    }

    public function countAll(): int
    {
        return (int) $this->createQueryBuilder('m')->select('COUNT(m.id)')->getQuery()->getSingleScalarResult();
    }

    /**
     * Films whose title contains $q (case-insensitive), best-known first: for the search type-ahead.
     *
     * @return list<Movie>
     */
    public function findTitleMatches(string $q, int $limit): array
    {
        /** @var list<Movie> $result */
        $result = $this->createQueryBuilder('m')
            ->where('LOWER(m.title) LIKE :q')
            ->setParameter('q', '%'.addcslashes(mb_strtolower($q), '%_').'%')
            ->orderBy('m.reviewCount', 'DESC')
            ->addOrderBy('m.title', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return $result;
    }

    /**
     * Films $user has not reviewed yet, optionally matching $q (title, director or cast), best-known first:
     * the picker behind "Write a review".
     */
    public function createReviewableQueryBuilder(User $user, ?string $q): QueryBuilder
    {
        $qb = $this->createQueryBuilder('m')
            ->innerJoin('m.director', 'd')
            ->where('m.id NOT IN (SELECT IDENTITY(rv.movie) FROM '.Review::class.' rv WHERE rv.author = :user)')
            ->setParameter('user', $user)
            ->orderBy('m.reviewCount', 'DESC')
            ->addOrderBy('m.title', 'ASC');

        $q = null === $q ? '' : mb_strtolower(trim($q));
        if ('' !== $q) {
            $qb->andWhere('LOWER(m.title) LIKE :q OR LOWER(d.name) LIKE :q OR m.id IN (SELECT mq.id FROM '.Movie::class.' mq JOIN mq.cast cq WHERE LOWER(cq.name) LIKE :q)')
                ->setParameter('q', '%'.addcslashes($q, '%_').'%');
        }

        return $qb;
    }
}
