<?php

declare(strict_types=1);

namespace App\Event;

use App\Entity\Movie;
use App\Entity\Review;

/**
 * Dispatched by App\Service\ReviewManager whenever a review is created, edited, deleted or
 * (un)hidden. Anything that depends on reviews (the cached rating on Movie, logging, future
 * notifications...) listens for this event instead of being hard-wired into the controllers.
 */
final class ReviewChangedEvent
{
    public const CREATED = 'created';
    public const UPDATED = 'updated';
    public const DELETED = 'deleted';
    public const MODERATED = 'moderated';

    /**
     * @param self::CREATED|self::UPDATED|self::DELETED|self::MODERATED $change
     */
    public function __construct(
        public readonly Movie $movie,
        public readonly string $change,
        public readonly ?Review $review = null,
    ) {
    }
}
