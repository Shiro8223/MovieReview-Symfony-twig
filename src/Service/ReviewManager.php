<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Review;
use App\Entity\ReviewReaction;
use App\Entity\User;
use App\Enum\ReactionType;
use App\Event\ReviewChangedEvent;
use App\Repository\ReviewReactionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;

/**
 * Application service for every write operation on reviews.
 *
 * Controllers stay thin (validate input, check permissions, render); persistence and side effects live
 * here, and are announced with a ReviewChangedEvent so other parts of the system can react without
 * this class knowing about them (open/closed principle).
 */
final class ReviewManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly EventDispatcherInterface $dispatcher,
        private readonly ReviewReactionRepository $reactions,
        private readonly WatchedManager $watched,
    ) {
    }

    public function save(Review $review): void
    {
        $isNew = null === $review->getId();

        $this->entityManager->persist($review);
        if ($isNew) {
            // Reviewing a film implies having watched it.
            $this->watched->markWatched($review->getAuthor(), $review->getMovie());
        } else {
            // Changed text needs a fresh look from a moderator.
            $review->requeue();
        }
        $this->entityManager->flush();

        $this->dispatcher->dispatch(new ReviewChangedEvent(
            $review->getMovie(),
            $isNew ? ReviewChangedEvent::CREATED : ReviewChangedEvent::UPDATED,
            $review,
        ));
    }

    public function delete(Review $review): void
    {
        $movie = $review->getMovie();
        $movie->getReviews()->removeElement($review);

        $this->entityManager->remove($review);
        $this->entityManager->flush();

        $this->dispatcher->dispatch(new ReviewChangedEvent($movie, ReviewChangedEvent::DELETED));
    }

    public function setHidden(Review $review, bool $hidden, ?string $note = null): void
    {
        $hidden ? $review->hide($note) : $review->unhide();
        $this->entityManager->flush();

        $this->dispatcher->dispatch(new ReviewChangedEvent($review->getMovie(), ReviewChangedEvent::MODERATED, $review));
    }

    /**
     * Applies $user's reaction of $type to $review and returns their reaction afterwards:
     *   no reaction yet       -> add $type
     *   a different reaction  -> switch to $type (one reaction per member per review)
     *   the same reaction     -> remove it (toggle off) and return null
     *
     * The cached total is re-counted from the table rather than incremented, so concurrent clicks
     * cannot drift it out of sync.
     */
    public function react(Review $review, User $user, ReactionType $type): ?ReactionType
    {
        $existing = $this->reactions->findOneByReviewAndUser($review, $user);
        $result = $type;

        if (null === $existing) {
            $reaction = new ReviewReaction($review, $user, $type);
            $review->getReactions()->add($reaction);
            $this->entityManager->persist($reaction);
        } elseif ($existing->getType() === $type) {
            $review->getReactions()->removeElement($existing);
            $this->entityManager->remove($existing);
            $result = null;
        } else {
            $existing->setType($type);
        }
        $this->entityManager->flush();

        $review->setReactionCount(array_sum($this->reactions->countsForReview($review)));
        $this->entityManager->flush();

        return $result;
    }
}
