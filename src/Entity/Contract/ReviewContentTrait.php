<?php

declare(strict_types=1);

namespace App\Entity\Contract;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The text and moderation state shared by every kind of review (movie reviews and director reviews).
 *
 * Kept in a trait rather than a mapped superclass because each review type has its own bidirectional
 * author/subject associations, which Doctrine does not allow on a mapped superclass. The star rating stays
 * in each entity so it can carry a subject-specific validation message.
 */
trait ReviewContentTrait
{
    #[ORM\Column(length: 120)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 120)]
    private ?string $headline = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 30, max: 10000, minMessage: 'A review needs at least {{ limit }} characters. Tell people why!')]
    private ?string $body = null;

    /** Hidden by a moderator: still stored (and visible to its author/moderators) but excluded from ratings. */
    #[ORM\Column(options: ['default' => false])]
    private bool $hidden = false;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    private ?string $moderationNote = null;

    /**
     * Moderation queue state. A review waits in the queue until a moderator approves it (approvedAt set).
     * A report sends it back to the queue (approvedAt cleared, reportCount raised) even if it was approved;
     * approving again resolves the open reports. Editing a review also sends it back for a fresh look.
     */
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $approvedAt = null;

    /** Open (unresolved) reports since the last approval. */
    #[ORM\Column(options: ['default' => 0])]
    private int $reportCount = 0;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $lastReportedAt = null;

    public function isApproved(): bool
    {
        return null !== $this->approvedAt;
    }

    public function getApprovedAt(): ?\DateTimeImmutable
    {
        return $this->approvedAt;
    }

    /** Marks the review as checked and resolves any open reports. */
    public function approve(?\DateTimeImmutable $at = null): static
    {
        $this->approvedAt = $at ?? new \DateTimeImmutable();
        $this->reportCount = 0;

        return $this;
    }

    /** A member reported it: back to the queue, flagged. */
    public function registerReport(?\DateTimeImmutable $at = null): static
    {
        ++$this->reportCount;
        $this->lastReportedAt = $at ?? new \DateTimeImmutable();
        $this->approvedAt = null;

        return $this;
    }

    /** Content changed (author edit): needs another look. */
    public function requeue(): static
    {
        $this->approvedAt = null;

        return $this;
    }

    public function getReportCount(): int
    {
        return $this->reportCount;
    }

    public function getLastReportedAt(): ?\DateTimeImmutable
    {
        return $this->lastReportedAt;
    }

    public function getHeadline(): ?string
    {
        return $this->headline;
    }

    public function setHeadline(?string $headline): static
    {
        $this->headline = null === $headline ? null : trim($headline);

        return $this;
    }

    public function getBody(): ?string
    {
        return $this->body;
    }

    public function setBody(?string $body): static
    {
        $this->body = null === $body ? null : trim($body);

        return $this;
    }

    public function isHidden(): bool
    {
        return $this->hidden;
    }

    public function hide(?string $note = null): static
    {
        $this->hidden = true;
        $this->moderationNote = $note;

        return $this;
    }

    public function unhide(): static
    {
        $this->hidden = false;
        $this->moderationNote = null;

        return $this;
    }

    public function getModerationNote(): ?string
    {
        return $this->moderationNote;
    }

    /** Short plain-text teaser for cards and listings. */
    public function getExcerpt(int $length = 220): string
    {
        $text = (string) $this->body;

        return mb_strlen($text) > $length ? rtrim(mb_substr($text, 0, $length)).'…' : $text;
    }
}
