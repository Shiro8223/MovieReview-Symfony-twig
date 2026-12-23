<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Contract\ModeratedReviewInterface;
use App\Entity\DirectorReview;
use App\Entity\ReviewReport;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ReviewReport>
 */
class ReviewReportRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ReviewReport::class);
    }

    public function hasReported(User $user, ModeratedReviewInterface $subject): bool
    {
        return null !== $this->findOneBy([$this->column($subject) => $subject, 'reporter' => $user]);
    }

    /**
     * Which of these reviews has $user already reported? One query for a whole list.
     *
     * @param iterable<ModeratedReviewInterface> $subjects all of one kind
     *
     * @return array<int, true> review id => true
     */
    public function reportedBy(User $user, iterable $subjects): array
    {
        $ids = [];
        $column = 'review';
        foreach ($subjects as $subject) {
            $ids[] = $subject->getId();
            $column = $this->column($subject);
        }
        if ([] === $ids) {
            return [];
        }

        $rows = $this->createQueryBuilder('x')
            ->select(\sprintf('IDENTITY(x.%s)', $column))
            ->where('x.reporter = :user')
            ->andWhere(\sprintf('x.%s IN (:ids)', $column))
            ->setParameter('user', $user)
            ->setParameter('ids', $ids)
            ->getQuery()
            ->getSingleColumnResult();

        return array_fill_keys(array_map('intval', $rows), true);
    }

    /**
     * Reasons given in reports since each review's last approval, for the moderation queue.
     *
     * @param iterable<ModeratedReviewInterface> $subjects all of one kind
     *
     * @return array<int, array<string, int>> review id => [reason label => count]
     */
    public function openReasonsFor(iterable $subjects): array
    {
        $byId = [];
        $column = 'review';
        foreach ($subjects as $subject) {
            if ($subject->getReportCount() > 0) {
                $byId[(int) $subject->getId()] = $subject;
            }
            $column = $this->column($subject);
        }
        if ([] === $byId) {
            return [];
        }

        /** @var list<ReviewReport> $reports */
        $reports = $this->createQueryBuilder('x')
            ->where(\sprintf('x.%s IN (:ids)', $column))
            ->setParameter('ids', array_keys($byId))
            ->orderBy('x.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        $reasons = [];
        foreach ($reports as $report) {
            $subject = $report->getSubject();
            $approvedAt = $subject->getApprovedAt();
            if (null !== $approvedAt && $report->getCreatedAt() <= $approvedAt) {
                continue; // resolved by an earlier approval
            }
            $label = $report->getReason()->label();
            $reasons[(int) $subject->getId()][$label] = ($reasons[(int) $subject->getId()][$label] ?? 0) + 1;
        }

        return $reasons;
    }

    /** @return 'review'|'directorReview' */
    private function column(ModeratedReviewInterface $subject): string
    {
        return $subject instanceof DirectorReview ? 'directorReview' : 'review';
    }
}
