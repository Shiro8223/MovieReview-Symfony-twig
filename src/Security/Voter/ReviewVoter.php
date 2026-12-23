<?php

declare(strict_types=1);

namespace App\Security\Voter;

use App\Entity\Contract\ModeratedReviewInterface;
use App\Entity\Review;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Object-level permissions for every kind of review (movie reviews and director reviews), i.e. the
 * "who may do what to THIS review" rules.
 *
 *  EDIT / DELETE : the review's author, or any moderator/admin
 *  MODERATE      : moderators/admins only (hide / unhide)
 *  REPORT        : any logged-in member except the author, on reviews that are not already hidden
 *  REACT         : movie reviews only; any logged-in member except the author, and not on hidden reviews
 *                  (reacting to your own review would only inflate its "Most reactions" ranking)
 *
 * Centralising this here keeps controllers and Twig templates free of duplicated if-statements:
 * both simply ask is_granted('REVIEW_EDIT', review), whichever kind of review it is.
 *
 * @extends Voter<string, ModeratedReviewInterface>
 */
final class ReviewVoter extends Voter
{
    public const EDIT = 'REVIEW_EDIT';
    public const DELETE = 'REVIEW_DELETE';
    public const MODERATE = 'REVIEW_MODERATE';
    public const REACT = 'REVIEW_REACT';
    public const REPORT = 'REVIEW_REPORT';

    public function __construct(private readonly AccessDecisionManagerInterface $accessDecisionManager)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return \in_array($attribute, [self::EDIT, self::DELETE, self::MODERATE, self::REACT, self::REPORT], true)
            && $subject instanceof ModeratedReviewInterface;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false; // anonymous visitors can read reviews but never change them
        }

        $isModerator = $this->accessDecisionManager->decide($token, [User::ROLE_MODERATOR]);

        return match ($attribute) {
            self::EDIT, self::DELETE => $subject->isAuthoredBy($user) || $isModerator,
            self::MODERATE => $isModerator,
            self::REACT => $subject instanceof Review && !$subject->isAuthoredBy($user) && !$subject->isHidden(),
            self::REPORT => !$subject->isAuthoredBy($user) && !$subject->isHidden(),
            default => false,
        };
    }
}
