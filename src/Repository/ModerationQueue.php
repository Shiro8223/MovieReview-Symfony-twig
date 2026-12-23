<?php

declare(strict_types=1);

namespace App\Repository;

use Doctrine\ORM\QueryBuilder;

/**
 * Moderation queue filters, shared by movie reviews and director reviews (same columns via ReviewContentTrait).
 *
 *  queue     not hidden and not yet approved; reported reviews first, then newest (the default view)
 *  reported  not hidden, with open reports
 *  approved  checked by a moderator and still fine
 *  hidden    taken down by a moderator
 *  all       everything, newest first
 */
final class ModerationQueue
{
    public const QUEUE = 'queue';
    public const REPORTED = 'reported';
    public const APPROVED = 'approved';
    public const HIDDEN = 'hidden';
    public const ALL = 'all';
    public const FILTERS = [
        'Needs review' => self::QUEUE,
        'Reported' => self::REPORTED,
        'Marked OK' => self::APPROVED,
        'Hidden' => self::HIDDEN,
        'All' => self::ALL,
    ];

    public static function apply(QueryBuilder $qb, string $alias, string $filter): QueryBuilder
    {
        match ($filter) {
            self::QUEUE => $qb->andWhere("$alias.hidden = false")->andWhere("$alias.approvedAt IS NULL")
                ->orderBy("$alias.reportCount", 'DESC')->addOrderBy("$alias.lastReportedAt", 'DESC')->addOrderBy("$alias.createdAt", 'DESC'),
            self::REPORTED => $qb->andWhere("$alias.hidden = false")->andWhere("$alias.reportCount > 0")
                ->orderBy("$alias.reportCount", 'DESC')->addOrderBy("$alias.lastReportedAt", 'DESC'),
            self::APPROVED => $qb->andWhere("$alias.hidden = false")->andWhere("$alias.approvedAt IS NOT NULL")->orderBy("$alias.approvedAt", 'DESC'),
            self::HIDDEN => $qb->andWhere("$alias.hidden = true")->orderBy("$alias.createdAt", 'DESC'),
            default => $qb->orderBy("$alias.createdAt", 'DESC'),
        };

        return $qb->addOrderBy("$alias.id", 'DESC');
    }

    /** COUNT version of apply() for the tab badges. */
    public static function count(QueryBuilder $qb, string $alias, string $filter): int
    {
        return (int) self::apply($qb, $alias, $filter)->resetDQLPart('orderBy')->select("COUNT($alias.id)")->getQuery()->getSingleScalarResult();
    }
}
