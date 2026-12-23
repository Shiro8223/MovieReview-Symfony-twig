<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\WatchedFilmRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * "I've watched this": one row per member per film. Writing a review marks the film as watched too.
 * Whether the list appears on the member's public profile is their choice (User::$watchedPublic).
 */
#[ORM\Entity(repositoryClass: WatchedFilmRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_watched_user_movie', fields: ['user', 'movie'])]
#[ORM\Index(name: 'idx_watched_at', fields: ['watchedAt'])]
class WatchedFilm
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $watchedAt;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: User::class)]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private User $user,
        #[ORM\ManyToOne(targetEntity: Movie::class)]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private Movie $movie,
        ?\DateTimeImmutable $watchedAt = null,
    ) {
        $this->watchedAt = $watchedAt ?? new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getMovie(): Movie
    {
        return $this->movie;
    }

    public function getWatchedAt(): \DateTimeImmutable
    {
        return $this->watchedAt;
    }
}
