<?php

declare(strict_types=1);

namespace App\Entity\Contract;

use App\Entity\User;

/**
 * What the ReviewVoter and the moderation tools need to know about any kind of review.
 * Implemented by Review (of a movie) and DirectorReview (of a director).
 */
interface ModeratedReviewInterface
{
    public function getId(): ?int;

    public function getAuthor(): User;

    public function isAuthoredBy(?User $user): bool;

    public function isHidden(): bool;

    public function hide(?string $note = null): static;

    public function unhide(): static;

    public function isApproved(): bool;

    public function getApprovedAt(): ?\DateTimeImmutable;

    public function approve(?\DateTimeImmutable $at = null): static;

    public function registerReport(?\DateTimeImmutable $at = null): static;

    public function requeue(): static;

    public function getReportCount(): int;
}
