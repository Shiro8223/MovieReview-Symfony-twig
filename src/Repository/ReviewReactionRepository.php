<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Review;
use App\Entity\ReviewReaction;
use App\Entity\User;
use App\Enum\ReactionType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ReviewReaction>
 */
class ReviewReactionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ReviewReaction::class);
    }

    public function findOneByReviewAndUser(Review $review, User $user): ?ReviewReaction
    {
        return $this->findOneBy(['review' => $review, 'user' => $user]);
    }

    /**
     * Per-type counts for one review, every type present (zeros included), in enum order.
     *
     * @return array<string, int>
     */
    public function countsForReview(Review $review): array
    {
        return $this->countsForReviews([$review])[(int) $review->getId()] ?? ReactionType::emptyCounts();
    }

    /**
     * Per-type counts for a whole page of reviews in ONE grouped query (no N+1).
     *
     * @param iterable<Review> $reviews
     *
     * @return array<int, array<string, int>> review id => [type => count]
     */
    public function countsForReviews(iterable $reviews): array
    {
        $ids = self::ids($reviews);
        if ([] === $ids) {
            return [];
        }

        $counts = array_fill_keys($ids, ReactionType::emptyCounts());

        /** @var list<array{rid: int|string, type: ReactionType|string, n: int|string}> $rows */
        $rows = $this->createQueryBuilder('x')
            ->select('IDENTITY(x.review) AS rid', 'x.type AS type', 'COUNT(x.id) AS n')
            ->where('x.review IN (:ids)')
            ->setParameter('ids', $ids)
            ->groupBy('x.review', 'x.type')
            ->getQuery()
            ->getArrayResult();

        foreach ($rows as $row) {
            $counts[(int) $row['rid']][self::value($row['type'])] = (int) $row['n'];
        }

        return $counts;
    }

    /**
     * Which reaction (if any) has $user left on each of the given reviews? One query for a whole page.
     *
     * @param iterable<Review> $reviews
     *
     * @return array<int, string> review id => reaction type value
     */
    public function typesChosenBy(User $user, iterable $reviews): array
    {
        $ids = self::ids($reviews);
        if ([] === $ids) {
            return [];
        }

        /** @var list<array{rid: int|string, type: ReactionType|string}> $rows */
        $rows = $this->createQueryBuilder('x')
            ->select('IDENTITY(x.review) AS rid', 'x.type AS type')
            ->where('x.user = :user')
            ->andWhere('x.review IN (:ids)')
            ->setParameter('user', $user)
            ->setParameter('ids', $ids)
            ->getQuery()
            ->getArrayResult();

        $chosen = [];
        foreach ($rows as $row) {
            $chosen[(int) $row['rid']] = self::value($row['type']);
        }

        return $chosen;
    }

    /**
     * Everything a list of review cards needs to draw its reaction bars: per-type counts for every
     * review, plus the viewer's own choice. Two queries for the whole list, whatever its length.
     *
     * @param iterable<Review> $reviews
     *
     * @return array{counts: array<int, array<string, int>>, mine: array<int, string>}
     */
    public function summaryFor(iterable $reviews, ?User $viewer): array
    {
        $list = \is_array($reviews) ? $reviews : iterator_to_array($reviews, false);

        return [
            'counts' => $this->countsForReviews($list),
            'mine' => null !== $viewer ? $this->typesChosenBy($viewer, $list) : [],
        ];
    }

    /** Array hydration may return the enum or its raw string depending on the ORM version; normalise. */
    private static function value(ReactionType|string $type): string
    {
        return $type instanceof ReactionType ? $type->value : $type;
    }

    /**
     * @param iterable<Review> $reviews
     *
     * @return list<int>
     */
    private static function ids(iterable $reviews): array
    {
        $ids = [];
        foreach ($reviews as $review) {
            if (null !== $review->getId()) {
                $ids[] = $review->getId();
            }
        }

        return $ids;
    }
}
