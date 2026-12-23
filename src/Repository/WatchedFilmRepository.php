<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Movie;
use App\Entity\Review;
use App\Entity\User;
use App\Entity\WatchedFilm;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<WatchedFilm>
 */
class WatchedFilmRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WatchedFilm::class);
    }

    public function findOneByUserAndMovie(User $user, Movie $movie): ?WatchedFilm
    {
        return $this->findOneBy(['user' => $user, 'movie' => $movie]);
    }

    public function hasWatched(User $user, Movie $movie): bool
    {
        return null !== $this->findOneByUserAndMovie($user, $movie);
    }

    /**
     * A member's watched films for their profile, newest first. With $reviewedOnly only films the member has
     * a visible review of are included (used when the watched list is private: their reviews stay public).
     * The matching reviews are fetched separately for the page (ReviewRepository::findByAuthorForMovies).
     */
    public function createProfileQueryBuilder(User $user, bool $reviewedOnly): QueryBuilder
    {
        $qb = $this->createQueryBuilder('w')
            ->addSelect('m')
            ->innerJoin('w.movie', 'm')
            ->where('w.user = :user')
            ->setParameter('user', $user)
            ->orderBy('w.watchedAt', 'DESC')
            ->addOrderBy('w.id', 'DESC');

        if ($reviewedOnly) {
            $qb->andWhere('m.id IN (SELECT IDENTITY(rv.movie) FROM '.Review::class.' rv WHERE rv.author = :user AND rv.hidden = false)');
        }

        return $qb;
    }

    /**
     * Watched entries the member has NOT reviewed (a review stands in for its watched entry on the timeline).
     *
     * @return list<WatchedFilm>
     */
    public function findWithoutReview(User $user): array
    {
        /** @var list<WatchedFilm> $rows */
        $rows = $this->createQueryBuilder('w')
            ->addSelect('m')
            ->innerJoin('w.movie', 'm')
            ->where('w.user = :user')
            ->andWhere('m.id NOT IN (SELECT IDENTITY(rv.movie) FROM '.Review::class.' rv WHERE rv.author = :user)')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();

        return $rows;
    }

    public function countForUser(User $user): int
    {
        return $this->count(['user' => $user]);
    }

    /**
     * Films the member has watched but not reviewed yet, newest first: prompts on the "Write a review" page.
     *
     * @return list<Movie>
     */
    public function findWatchedNotReviewed(User $user, int $limit): array
    {
        /** @var list<WatchedFilm> $rows */
        $rows = $this->createQueryBuilder('w')
            ->addSelect('m')
            ->innerJoin('w.movie', 'm')
            ->leftJoin(Review::class, 'r', 'WITH', 'r.movie = m AND r.author = :user')
            ->where('w.user = :user')
            ->andWhere('r.id IS NULL')
            ->setParameter('user', $user)
            ->orderBy('w.watchedAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return array_map(static fn (WatchedFilm $w): Movie => $w->getMovie(), $rows);
    }
}
