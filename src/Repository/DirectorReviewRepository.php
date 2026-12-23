<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\DirectorReview;
use App\Entity\Person;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DirectorReview>
 */
class DirectorReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DirectorReview::class);
    }

    /**
     * @return list<int>
     */
    public function visibleRatingsFor(Person $director): array
    {
        $rows = $this->createQueryBuilder('d')
            ->select('d.rating')
            ->where('d.director = :director')
            ->andWhere('d.hidden = false')
            ->setParameter('director', $director)
            ->getQuery()
            ->getSingleColumnResult();

        return array_values(array_map('intval', $rows));
    }

    /**
     * Visible-review count and mean per director, for every director that has at least one review.
     *
     * @return array<int, array{count: int, average: float}> person id => stats
     */
    public function statsByDirector(): array
    {
        /** @var list<array{pid: int|string, cnt: int|string, avg: float|string}> $rows */
        $rows = $this->createQueryBuilder('d')
            ->select('IDENTITY(d.director) AS pid', 'COUNT(d.id) AS cnt', 'AVG(d.rating) AS avg')
            ->where('d.hidden = false')
            ->groupBy('d.director')
            ->getQuery()
            ->getArrayResult();

        $stats = [];
        foreach ($rows as $row) {
            $stats[(int) $row['pid']] = ['count' => (int) $row['cnt'], 'average' => (float) $row['avg']];
        }

        return $stats;
    }

    /** Mean of every visible director review ("C" for the directors' weighted ranking). */
    public function globalAverage(): ?float
    {
        $avg = $this->createQueryBuilder('d')
            ->select('AVG(d.rating)')
            ->where('d.hidden = false')
            ->getQuery()
            ->getSingleScalarResult();

        return null === $avg ? null : (float) $avg;
    }

    /**
     * Reviews on a director's page; hidden ones only for moderators and for their own author.
     */
    public function createForDirectorQueryBuilder(Person $director, bool $includeHidden, ?User $viewer): QueryBuilder
    {
        $qb = $this->createQueryBuilder('d')
            ->addSelect('a', 'f')
            ->innerJoin('d.author', 'a')
            ->leftJoin('d.standoutFilm', 'f')
            ->where('d.director = :director')
            ->setParameter('director', $director)
            ->orderBy('d.createdAt', 'DESC')
            ->addOrderBy('d.id', 'DESC');

        if (!$includeHidden) {
            if (null !== $viewer) {
                $qb->andWhere('d.hidden = false OR d.author = :viewer')->setParameter('viewer', $viewer);
            } else {
                $qb->andWhere('d.hidden = false');
            }
        }

        return $qb;
    }

    public function createByAuthorQueryBuilder(User $author, bool $includeHidden): QueryBuilder
    {
        $qb = $this->createQueryBuilder('d')
            ->addSelect('p')
            ->innerJoin('d.director', 'p')
            ->where('d.author = :author')
            ->setParameter('author', $author)
            ->orderBy('d.createdAt', 'DESC');

        if (!$includeHidden) {
            $qb->andWhere('d.hidden = false');
        }

        return $qb;
    }

    /** Moderation dashboard list for one of the ModerationQueue filters. */
    public function createModerationQueryBuilder(string $filter): QueryBuilder
    {
        $qb = $this->createQueryBuilder('d')
            ->addSelect('a', 'p')
            ->innerJoin('d.author', 'a')
            ->innerJoin('d.director', 'p');

        return ModerationQueue::apply($qb, 'd', $filter);
    }

    public function countForModeration(string $filter): int
    {
        return ModerationQueue::count($this->createQueryBuilder('d'), 'd', $filter);
    }

    public function findOneByDirectorAndAuthor(Person $director, User $author): ?DirectorReview
    {
        return $this->findOneBy(['director' => $director, 'author' => $author]);
    }

    /**
     * @return list<DirectorReview>
     */
    public function findLatestVisible(int $limit): array
    {
        /** @var list<DirectorReview> $result */
        $result = $this->createQueryBuilder('d')
            ->addSelect('a', 'p')
            ->innerJoin('d.author', 'a')
            ->innerJoin('d.director', 'p')
            ->where('d.hidden = false')
            ->orderBy('d.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return $result;
    }
}
