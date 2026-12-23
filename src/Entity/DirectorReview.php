<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Contract\ModeratedReviewInterface;
use App\Entity\Contract\ReviewContentTrait;
use App\Entity\Contract\TimestampableTrait;
use App\Repository\DirectorReviewRepository;
use Awd\RatingBundle\Validator\ValidRating;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

/**
 * A member's review of a director's body of work (not of a single film): one per member per director.
 *
 * Shares its text/moderation fields with Review through ReviewContentTrait and its permission rules
 * through ModeratedReviewInterface, and its star rating goes through the same awd/rating-bundle validator
 * and calculator, which shows the bundle reused for a second, independent kind of rating.
 */
#[ORM\Entity(repositoryClass: DirectorReviewRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_director_review_author', fields: ['director', 'author'])]
#[ORM\Index(name: 'idx_director_review_created', fields: ['createdAt'])]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(
    fields: ['director', 'author'],
    message: 'You have already reviewed this director. Edit your existing review instead.',
    errorPath: 'headline',
)]
class DirectorReview implements ModeratedReviewInterface
{
    use ReviewContentTrait;
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Person::class, inversedBy: 'directorReviews')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Person $director;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'directorReviews')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $author;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotNull(message: 'Please give the director a star rating.')]
    #[ValidRating]
    private ?int $rating = null;

    /** Optional: the film that best shows why the reviewer rates this director as they do. */
    #[ORM\ManyToOne(targetEntity: Movie::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Movie $standoutFilm = null;

    public function __construct(Person $director, User $author)
    {
        $this->director = $director;
        $this->author = $author;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDirector(): Person
    {
        return $this->director;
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

    public function getStandoutFilm(): ?Movie
    {
        return $this->standoutFilm;
    }

    public function setStandoutFilm(?Movie $standoutFilm): static
    {
        $this->standoutFilm = $standoutFilm;

        return $this;
    }

    /** The stand-out film must be one this director actually made. */
    #[Assert\Callback]
    public function validateStandoutFilm(ExecutionContextInterface $context): void
    {
        if (null !== $this->standoutFilm && $this->standoutFilm->getDirector() !== $this->director) {
            $context->buildViolation('Pick one of this director\'s own films.')
                ->atPath('standoutFilm')
                ->addViolation();
        }
    }
}
