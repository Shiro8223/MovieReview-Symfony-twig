<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Contract\SluggableInterface;
use App\Entity\Contract\TimestampableTrait;
use App\Repository\MovieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * A film that can be reviewed by many users.
 *
 * reviewCount / averageRating are a *denormalised cache* of the visible reviews, maintained by
 * App\EventListener\RatingAggregateListener. Caching them lets the faceted search filter and sort
 * by rating with a plain indexed column instead of a GROUP BY over every review.
 */
#[ORM\Entity(repositoryClass: MovieRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_movie_slug', fields: ['slug'])]
#[ORM\UniqueConstraint(name: 'uniq_movie_title_year', fields: ['title', 'releaseYear'])]
#[ORM\Index(name: 'idx_movie_year', fields: ['releaseYear'])]
#[ORM\Index(name: 'idx_movie_rating', fields: ['averageRating'])]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(
    fields: ['title', 'releaseYear'],
    message: 'This movie is already on CineCritique. Open it and add your review instead.',
    errorPath: 'title',
)]
class Movie implements SluggableInterface
{
    use TimestampableTrait;

    public const FIRST_FILM_YEAR = 1888; // Roundhay Garden Scene

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 160)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 160)]
    private ?string $title = null;

    #[ORM\Column(length: 190)]
    private ?string $slug = null;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotNull]
    #[Assert\Range(min: self::FIRST_FILM_YEAR, max: 2100)]
    private ?int $releaseYear = null;

    /** Running time in minutes. */
    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotNull]
    #[Assert\Range(min: 1, max: 900)]
    private ?int $runningTime = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 2000)]
    private ?string $synopsis = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $posterFilename = null;

    #[ORM\ManyToOne(targetEntity: Person::class, inversedBy: 'directedMovies', cascade: ['persist'])]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Please name the director.')]
    #[Assert\Valid]
    private ?Person $director = null;

    /**
     * @var Collection<int, Person>
     */
    #[ORM\ManyToMany(targetEntity: Person::class, inversedBy: 'actingCredits', cascade: ['persist'])]
    #[ORM\JoinTable(name: 'movie_cast')]
    #[ORM\OrderBy(['name' => 'ASC'])]
    #[Assert\Count(min: 1, max: 30, minMessage: 'List at least one actor.')]
    #[Assert\Valid]
    private Collection $cast;

    /**
     * @var Collection<int, Genre>
     */
    #[ORM\ManyToMany(targetEntity: Genre::class, inversedBy: 'movies')]
    #[ORM\JoinTable(name: 'movie_genre')]
    #[ORM\OrderBy(['name' => 'ASC'])]
    #[Assert\Count(min: 1, max: 3, minMessage: 'Pick at least one genre.', maxMessage: 'Pick at most {{ limit }} genres.')]
    private Collection $genres;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?User $addedBy = null;

    /**
     * @var Collection<int, Review>
     */
    #[ORM\OneToMany(targetEntity: Review::class, mappedBy: 'movie', orphanRemoval: true)]
    #[ORM\OrderBy(['createdAt' => 'DESC'])]
    private Collection $reviews;

    #[ORM\Column(options: ['default' => 0])]
    private int $reviewCount = 0;

    #[ORM\Column(nullable: true)]
    private ?float $averageRating = null;

    public function __construct()
    {
        $this->cast = new ArrayCollection();
        $this->genres = new ArrayCollection();
        $this->reviews = new ArrayCollection();
    }

    public function __toString(): string
    {
        return \sprintf('%s (%d)', $this->title, $this->releaseYear);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = trim($title);

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function getSlugSource(): string
    {
        return $this->title.' '.$this->releaseYear;
    }

    public function getReleaseYear(): ?int
    {
        return $this->releaseYear;
    }

    public function setReleaseYear(?int $releaseYear): static
    {
        $this->releaseYear = $releaseYear;

        return $this;
    }

    public function getRunningTime(): ?int
    {
        return $this->runningTime;
    }

    public function setRunningTime(?int $runningTime): static
    {
        $this->runningTime = $runningTime;

        return $this;
    }

    /** "2h 50m" style label for templates. */
    public function getRunningTimeLabel(): string
    {
        if (null === $this->runningTime) {
            return '';
        }
        $hours = intdiv($this->runningTime, 60);
        $minutes = $this->runningTime % 60;

        return $hours > 0 ? \sprintf('%dh %02dm', $hours, $minutes) : \sprintf('%dm', $minutes);
    }

    public function getSynopsis(): ?string
    {
        return $this->synopsis;
    }

    public function setSynopsis(?string $synopsis): static
    {
        $this->synopsis = $synopsis;

        return $this;
    }

    public function getPosterFilename(): ?string
    {
        return $this->posterFilename;
    }

    public function setPosterFilename(?string $posterFilename): static
    {
        $this->posterFilename = $posterFilename;

        return $this;
    }

    public function getDirector(): ?Person
    {
        return $this->director;
    }

    public function setDirector(?Person $director): static
    {
        $this->director = $director;

        return $this;
    }

    /**
     * @return Collection<int, Person>
     */
    public function getCast(): Collection
    {
        return $this->cast;
    }

    public function addCastMember(Person $person): static
    {
        if (!$this->cast->contains($person)) {
            $this->cast->add($person);
        }

        return $this;
    }

    public function removeCastMember(Person $person): static
    {
        $this->cast->removeElement($person);

        return $this;
    }

    /**
     * Replaces the whole cast list (used by the form's comma-separated actor field).
     *
     * @param iterable<Person> $people
     */
    public function setCast(iterable $people): static
    {
        $this->cast->clear();
        foreach ($people as $person) {
            $this->addCastMember($person);
        }

        return $this;
    }

    /**
     * @return Collection<int, Genre>
     */
    public function getGenres(): Collection
    {
        return $this->genres;
    }

    public function addGenre(Genre $genre): static
    {
        if (!$this->genres->contains($genre)) {
            $this->genres->add($genre);
        }

        return $this;
    }

    public function removeGenre(Genre $genre): static
    {
        $this->genres->removeElement($genre);

        return $this;
    }

    public function getAddedBy(): ?User
    {
        return $this->addedBy;
    }

    public function setAddedBy(?User $addedBy): static
    {
        $this->addedBy = $addedBy;

        return $this;
    }

    /**
     * @return Collection<int, Review>
     */
    public function getReviews(): Collection
    {
        return $this->reviews;
    }

    public function getReviewCount(): int
    {
        return $this->reviewCount;
    }

    public function getAverageRating(): ?float
    {
        return $this->averageRating;
    }

    /** Called only by the rating aggregate subscriber. */
    public function updateRatingStats(int $reviewCount, ?float $averageRating): static
    {
        $this->reviewCount = $reviewCount;
        $this->averageRating = $reviewCount > 0 ? $averageRating : null;

        return $this;
    }
}
