<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Contract\ModeratedReviewInterface;
use App\Entity\Contract\ReviewContentTrait;
use App\Entity\Contract\TimestampableTrait;
use App\Repository\ReviewRepository;
use Awd\RatingBundle\Validator\ValidRating;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * One user's review of one movie (enforced by a unique constraint: edit, don't duplicate).
 */
#[ORM\Entity(repositoryClass: ReviewRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_review_movie_author', fields: ['movie', 'author'])]
#[ORM\Index(name: 'idx_review_created', fields: ['createdAt'])]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(
    fields: ['movie', 'author'],
    message: 'You have already reviewed this movie. Edit your existing review instead.',
    errorPath: 'headline',
)]
class Review implements ModeratedReviewInterface
{
    use ReviewContentTrait;
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Movie::class, inversedBy: 'reviews')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Movie $movie;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'reviews')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $author;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotNull(message: 'Please give the movie a star rating.')]
    #[ValidRating]
    private ?int $rating = null;

    #[ORM\Column(options: ['default' => false])]
    private bool $containsSpoilers = false;

    /** Cached total of all reactions (any type), so "Most reactions" can sort on a plain column. */
    #[ORM\Column(options: ['default' => 0])]
    private int $reactionCount = 0;

    /**
     * @var Collection<int, ReviewReaction>
     */
    #[ORM\OneToMany(targetEntity: ReviewReaction::class, mappedBy: 'review', orphanRemoval: true)]
    private Collection $reactions;

    public function __construct(Movie $movie, User $author)
    {
        $this->movie = $movie;
        $this->author = $author;
        $this->reactions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMovie(): Movie
    {
        return $this->movie;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function isAuthoredBy(?User $user): bool
    {
        return null !== $user && null !== $user->getId() && $user->getId() === $this->author->getId();
    }

    public function getRating(): ?int
    {
        return $this->rating;
    }

    public function setRating(?int $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    public function containsSpoilers(): bool
    {
        return $this->containsSpoilers;
    }

    public function setContainsSpoilers(bool $containsSpoilers): static
    {
        $this->containsSpoilers = $containsSpoilers;

        return $this;
    }

    public function getReactionCount(): int
    {
        return $this->reactionCount;
    }

    public function setReactionCount(int $reactionCount): static
    {
        $this->reactionCount = max(0, $reactionCount);

        return $this;
    }

    /**
     * @return Collection<int, ReviewReaction>
     */
    public function getReactions(): Collection
    {
        return $this->reactions;
    }
}
