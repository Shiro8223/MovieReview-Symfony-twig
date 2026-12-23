<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\ReactionType;
use App\Repository\ReviewReactionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * One member's reaction to one review. The unique constraint means a member has at most one reaction
 * per review: picking another type changes it, picking the same type again removes it.
 */
#[ORM\Entity(repositoryClass: ReviewReactionRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_reaction_review_user', fields: ['review', 'user'])]
class ReviewReaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: Review::class, inversedBy: 'reactions')]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private Review $review,
        #[ORM\ManyToOne(targetEntity: User::class)]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private User $user,
        #[ORM\Column(length: 16, enumType: ReactionType::class)]
        private ReactionType $type,
    ) {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReview(): Review
    {
        return $this->review;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getType(): ReactionType
    {
        return $this->type;
    }

    public function setType(ReactionType $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
