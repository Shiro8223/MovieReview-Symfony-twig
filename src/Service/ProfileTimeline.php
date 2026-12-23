<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\DirectorReview;
use App\Entity\Review;
use App\Entity\User;
use App\Entity\WatchedFilm;
use App\Repository\DirectorReviewRepository;
use App\Repository\ReviewRepository;
use App\Repository\WatchedFilmRepository;

/**
 * A member's activity as one dated timeline: film reviews, director reviews and (if the member shows them)
 * films watched without a review. Entries are merged in PHP; a member has at most a few hundred.
 */
final class ProfileTimeline
{
    public const NEWEST = 'newest';
    public const OLDEST = 'oldest';
    public const FILMS = 'films';
    public const DIRECTORS = 'directors';
    public const FILTERS = [
        'Newest' => self::NEWEST,
        'Oldest' => self::OLDEST,
        'Film reviews' => self::FILMS,
        'Director reviews' => self::DIRECTORS,
    ];

    public function __construct(
        private readonly ReviewRepository $reviews,
        private readonly DirectorReviewRepository $directorReviews,
        private readonly WatchedFilmRepository $watched,
    ) {
    }

    /**
     * @return list<array{type: 'film_review'|'director_review'|'watched', date: \DateTimeImmutable, item: Review|DirectorReview|WatchedFilm}>
     */
    public function entries(User $member, string $filter, bool $includeHidden, bool $includeWatched): array
    {
        $entries = [];
        if (self::DIRECTORS !== $filter) {
            /** @var list<Review> $reviews */
            $reviews = $this->reviews->createByAuthorQueryBuilder($member, $includeHidden)->getQuery()->getResult();
            foreach ($reviews as $review) {
                $entries[] = ['type' => 'film_review', 'date' => $review->getCreatedAt() ?? new \DateTimeImmutable(), 'item' => $review];
            }
        }
        if (self::FILMS !== $filter) {
            /** @var list<DirectorReview> $directorReviews */
            $directorReviews = $this->directorReviews->createByAuthorQueryBuilder($member, $includeHidden)->getQuery()->getResult();
            foreach ($directorReviews as $review) {
                $entries[] = ['type' => 'director_review', 'date' => $review->getCreatedAt() ?? new \DateTimeImmutable(), 'item' => $review];
            }
        }
        if ($includeWatched && \in_array($filter, [self::NEWEST, self::OLDEST], true)) {
            foreach ($this->watched->findWithoutReview($member) as $watched) {
                $entries[] = ['type' => 'watched', 'date' => $watched->getWatchedAt(), 'item' => $watched];
            }
        }

        $oldestFirst = self::OLDEST === $filter;
        usort($entries, static fn (array $a, array $b): int => $oldestFirst ? $a['date'] <=> $b['date'] : $b['date'] <=> $a['date']);

        return $entries;
    }
}
