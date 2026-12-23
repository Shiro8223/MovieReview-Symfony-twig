<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\DirectorReview;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Write operations on director reviews. Director ratings are computed on read (DirectorStatistics),
 * so the only side effect to manage is clearing the memoised prior mean.
 */
final class DirectorReviewManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DirectorStatistics $statistics,
    ) {
    }

    public function save(DirectorReview $review): void
    {
        if (null !== $review->getId()) {
            $review->requeue(); // changed text needs a fresh look from a moderator
        }
        $this->entityManager->persist($review);
        $this->entityManager->flush();
        $this->statistics->reset();
    }

    public function delete(DirectorReview $review): void
    {
        $review->getDirector()->getDirectorReviews()->removeElement($review);
        $this->entityManager->remove($review);
        $this->entityManager->flush();
        $this->statistics->reset();
    }

    public function setHidden(DirectorReview $review, bool $hidden, ?string $note = null): void
    {
        $hidden ? $review->hide($note) : $review->unhide();
        $this->entityManager->flush();
        $this->statistics->reset();
    }
}
