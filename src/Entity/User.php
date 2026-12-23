<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Contract\TimestampableTrait;
use App\Repository\UserRepository;
use Deprecated;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[ORM\UniqueConstraint(name: 'UNIQ_USER_DISPLAY_NAME', fields: ['displayName'])]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email address.')]
#[UniqueEntity(fields: ['displayName'], message: 'That display name is already taken.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    use TimestampableTrait;

    public const ROLE_USER = 'ROLE_USER';
    public const ROLE_MODERATOR = 'ROLE_MODERATOR';
    public const ROLE_ADMIN = 'ROLE_ADMIN';

    /** Current version of the terms and privacy notice shown at /terms; stored with each new member's consent. */
    public const TERMS_VERSION = '2026-11';

    /** Roles an administrator can assign, highest first (hierarchy is defined in security.yaml). */
    public const ASSIGNABLE_ROLES = [
        'Administrator' => self::ROLE_ADMIN,
        'Moderator' => self::ROLE_MODERATOR,
        'Member' => self::ROLE_USER,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    #[Assert\Email]
    #[Assert\Length(max: 180)]
    private ?string $email = null;

    #[ORM\Column(length: 40)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 40)]
    #[Assert\Regex(pattern: '/^[\p{L}\p{N}_. -]+$/u', message: 'Use letters, numbers, spaces, dots, dashes or underscores only.')]
    private ?string $displayName = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string|null The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $avatarFilename = null;

    #[ORM\Column(length: 500, nullable: true)]
    #[Assert\Length(max: 500)]
    private ?string $bio = null;

    #[ORM\Column(options: ['default' => false])]
    private bool $banned = false;

    /**
     * Record of consent to the terms and privacy notice (UK GDPR Art. 7(1): consent must be demonstrable).
     * Null for accounts created before the terms existed.
     */
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $termsAcceptedAt = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $termsVersion = null;

    /**
     * Show the "Watched" list on the public profile? Off by default (privacy by default, UK GDPR Art. 25);
     * the member's reviews are public either way.
     */
    #[ORM\Column(options: ['default' => false])]
    private bool $watchedPublic = false;

    /**
     * @var Collection<int, Review>
     */
    #[ORM\OneToMany(targetEntity: Review::class, mappedBy: 'author', orphanRemoval: true, fetch: 'EXTRA_LAZY')] // |length => SQL COUNT
    #[ORM\OrderBy(['createdAt' => 'DESC'])]
    private Collection $reviews;

    /**
     * @var Collection<int, DirectorReview>
     */
    #[ORM\OneToMany(targetEntity: DirectorReview::class, mappedBy: 'author', orphanRemoval: true, fetch: 'EXTRA_LAZY')]
    #[ORM\OrderBy(['createdAt' => 'DESC'])]
    private Collection $directorReviews;

    public function __construct()
    {
        $this->reviews = new ArrayCollection();
        $this->directorReviews = new ArrayCollection();
    }

    /**
     * @return Collection<int, DirectorReview>
     */
    public function getDirectorReviews(): Collection
    {
        return $this->directorReviews;
    }

    public function __toString(): string
    {
        return (string) $this->displayName;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = mb_strtolower(trim($email));

        return $this;
    }

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function setDisplayName(string $displayName): static
    {
        $this->displayName = trim($displayName);

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        if (null === $this->email || '' === $this->email) {
            throw new \LogicException('A user must have an e-mail address before it can be authenticated.');
        }

        return $this->email;
    }

    /**
     * @see UserInterface
     *
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = self::ROLE_USER;

        return array_values(array_unique($roles));
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = array_values(array_unique($roles));

        return $this;
    }

    /** Highest role held, for display (the hierarchy itself lives in security.yaml). */
    public function getPrimaryRole(): string
    {
        foreach (self::ASSIGNABLE_ROLES as $role) {
            if (\in_array($role, $this->getRoles(), true)) {
                return $role;
            }
        }

        return self::ROLE_USER;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     *
     * @return array<string, mixed>
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', (string) $this->password);

        return $data;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    public function getAvatarFilename(): ?string
    {
        return $this->avatarFilename;
    }

    public function setAvatarFilename(?string $avatarFilename): static
    {
        $this->avatarFilename = $avatarFilename;

        return $this;
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(?string $bio): static
    {
        $this->bio = $bio;

        return $this;
    }

    public function isBanned(): bool
    {
        return $this->banned;
    }

    public function setBanned(bool $banned): static
    {
        $this->banned = $banned;

        return $this;
    }

    public function acceptTerms(string $version, ?\DateTimeImmutable $at = null): static
    {
        $this->termsVersion = $version;
        $this->termsAcceptedAt = $at ?? new \DateTimeImmutable();

        return $this;
    }

    public function getTermsAcceptedAt(): ?\DateTimeImmutable
    {
        return $this->termsAcceptedAt;
    }

    public function getTermsVersion(): ?string
    {
        return $this->termsVersion;
    }

    public function isWatchedPublic(): bool
    {
        return $this->watchedPublic;
    }

    public function setWatchedPublic(bool $watchedPublic): static
    {
        $this->watchedPublic = $watchedPublic;

        return $this;
    }

    /**
     * @return Collection<int, Review>
     */
    public function getReviews(): Collection
    {
        return $this->reviews;
    }
}
