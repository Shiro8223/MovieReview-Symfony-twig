<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Movie;
use App\Entity\User;
use App\Entity\WatchedFilm;
use App\Repository\ReviewRepository;
use App\Repository\WatchedFilmRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Writes for the "watched" list. Idempotent: marking an already-watched film does nothing.
 */
final class WatchedManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly WatchedFilmRepository $watched,
        private readonly ReviewRepository $reviews,
    ) {
    }

    /** Adds the film to the member's watched list if it is not there yet (no flush). */
    public function markWatched(User $user, Movie $movie): void
    {
        if (!$this->watched->hasWatched($user, $movie)) {
            $this->entityManager->persist(new WatchedFilm($user, $movie));
        }
    }

    /**
     * Toggles the film on/off the list and returns whether it is now marked as watched.
     * A film the member has reviewed always stays on the list (every review implies a watched film).
     */
    public function toggle(User $user, Movie $movie): bool
    {
        $existing = $this->watched->findOneByUserAndMovie($user, $movie);
        if (null !== $existing && null !== $this->reviews->findOneByMovieAndAuthor($movie, $user)) {
            return true;
        }
        if (null !== $existing) {
            $this->entityManager->remove($existing);
        } else {
            $this->entityManager->persist(new WatchedFilm($user, $movie));
        }
        $this->entityManager->flush();

        return null === $existing;
    }
}
