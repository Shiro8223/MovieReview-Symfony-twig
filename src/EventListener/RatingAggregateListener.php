<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Event\ReviewChangedEvent;
use App\Repository\ReviewRepository;
use App\Service\RatingStatistics;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Keeps Movie::$reviewCount and Movie::$averageRating in step with the movie's *visible* reviews.
 *
 * Recomputing from the database (rather than incrementing/decrementing) makes the cache self-healing:
 * whatever happened before, after any change the numbers are exactly right again.
 */
#[AsEventListener]
final class RatingAggregateListener
{
    public function __construct(
        private readonly ReviewRepository $reviews,
        private readonly EntityManagerInterface $entityManager,
        private readonly RatingStatistics $ratingStatistics,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function __invoke(ReviewChangedEvent $event): void
    {
        $movie = $event->movie;
        $stats = $this->reviews->statsForMovie($movie);

        $movie->updateRatingStats($stats['count'], $stats['average']);
        $this->entityManager->flush();

        // The site-wide mean ("C") has changed too.
        $this->ratingStatistics->reset();

        $this->logger->info('Review {change} for "{movie}": {count} visible reviews, average {avg}.', [
            'change' => $event->change,
            'movie' => $movie->getTitle(),
            'count' => $stats['count'],
            'avg' => null === $stats['average'] ? 'n/a' : round($stats['average'], 2),
        ]);
    }
}
