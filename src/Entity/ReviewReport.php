<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Contract\ModeratedReviewInterface;
use App\Enum\ReportReason;
use App\Repository\ReviewReportRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * A member's report of a review (movie review or director review: exactly one of the two is set).
 * One report per member per review (unique constraints); reports stay as history after a moderator acts.
 */
#[ORM\Entity(repositoryClass: ReviewReportRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_report_review_reporter', fields: ['review', 'reporter'])]
#[ORM\UniqueConstraint(name: 'uniq_report_director_review_reporter', fields: ['directorReview', 'reporter'])]
class ReviewReport
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Review::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?Review $review = null;

    #[ORM\ManyToOne(targetEntity: DirectorReview::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?DirectorReview $directorReview = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    public function __construct(
        ModeratedReviewInterface $subject,
        #[ORM\ManyToOne(targetEntity: User::class)]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private User $reporter,
        #[ORM\Column(length: 20, enumType: ReportReason::class)]
        private ReportReason $reason,
    ) {
        if ($subject instanceof Review) {
            $this->review = $subject;
        } elseif ($subject instanceof DirectorReview) {
            $this->directorReview = $subject;
        } else {
            throw new \InvalidArgumentException('Only movie reviews and director reviews can be reported.');
        }
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSubject(): ModeratedReviewInterface
    {
        return $this->review ?? $this->directorReview ?? throw new \LogicException('Report without a subject.');
    }

    public function getReporter(): User
    {
        return $this->reporter;
    }

    public function getReason(): ReportReason
    {
        return $this->reason;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
