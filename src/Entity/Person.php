<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Contract\SluggableInterface;
use App\Repository\PersonRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * A film-maker: the same Person can direct some movies and act in others, which is why directors
 * and actors share one table instead of two duplicated ones.
 */
#[ORM\Entity(repositoryClass: PersonRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_person_name', fields: ['name'])]
#[ORM\UniqueConstraint(name: 'uniq_person_slug', fields: ['slug'])]
#[UniqueEntity(fields: ['name'])]
class Person implements SluggableInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    private ?string $name = null;

    #[ORM\Column(length: 140)]
    private ?string $slug = null;

    /**
     * @var Collection<int, Movie>
     */
    #[ORM\OneToMany(targetEntity: Movie::class, mappedBy: 'director')]
    #[ORM\OrderBy(['releaseYear' => 'DESC'])]
    private Collection $directedMovies;

    /**
     * @var Collection<int, Movie>
     */
    #[ORM\ManyToMany(targetEntity: Movie::class, mappedBy: 'cast')]
    #[ORM\OrderBy(['releaseYear' => 'DESC'])]
    private Collection $actingCredits;

    /**
     * Reviews of this person as a director (see DirectorReview).
     *
     * @var Collection<int, DirectorReview>
     */
    #[ORM\OneToMany(targetEntity: DirectorReview::class, mappedBy: 'director', orphanRemoval: true, fetch: 'EXTRA_LAZY')]
    private Collection $directorReviews;

    public function __construct(?string $name = null)
    {
        $this->directedMovies = new ArrayCollection();
        $this->actingCredits = new ArrayCollection();
        $this->directorReviews = new ArrayCollection();
        if (null !== $name) {
            $this->setName($name);
        }
    }

    public function __toString(): string
    {
        return (string) $this->name;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        // Collapse internal whitespace so "Al  Pacino" and "Al Pacino" are the same person.
        $this->name = (string) preg_replace('/\s+/u', ' ', trim($name));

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
        return (string) $this->name;
    }

    /**
     * @return Collection<int, Movie>
     */
    public function getDirectedMovies(): Collection
    {
        return $this->directedMovies;
    }

    /**
     * @return Collection<int, Movie>
     */
    public function getActingCredits(): Collection
    {
        return $this->actingCredits;
    }

    /**
     * @return Collection<int, DirectorReview>
     */
    public function getDirectorReviews(): Collection
    {
        return $this->directorReviews;
    }

    public function isDirector(): bool
    {
        return !$this->directedMovies->isEmpty();
    }

    /**
     * First and latest release year of the films this person directed, e.g. [1995, 2009]; null if none.
     *
     * @return array{int, int}|null
     */
    public function getDirectingSpan(): ?array
    {
        $years = array_filter($this->directedMovies->map(static fn (Movie $m): ?int => $m->getReleaseYear())->toArray());

        return [] === $years ? null : [min($years), max($years)];
    }

    /**
     * Actors who appear in at least $minFilms of this director's films, most frequent first.
     *
     * @return list<array{person: Person, films: int}>
     */
    public function getFrequentCollaborators(int $minFilms = 2): array
    {
        $tally = [];
        foreach ($this->directedMovies as $movie) {
            foreach ($movie->getCast() as $actor) {
                $key = spl_object_id($actor);
                $tally[$key] ??= ['person' => $actor, 'films' => 0];
                ++$tally[$key]['films'];
            }
        }

        $collaborators = array_values(array_filter($tally, static fn (array $row): bool => $row['films'] >= $minFilms));
        usort($collaborators, static fn (array $a, array $b): int => [$b['films'], (string) $a['person']->getName()] <=> [$a['films'], (string) $b['person']->getName()]);

        return $collaborators;
    }
}
