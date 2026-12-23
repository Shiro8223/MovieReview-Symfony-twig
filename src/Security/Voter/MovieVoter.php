<?php

declare(strict_types=1);

namespace App\Security\Voter;

use App\Entity\Movie;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 *  EDIT   : the member who added the movie (fix typos), or a moderator/admin
 *  DELETE : administrators only (deleting a movie also deletes everyone's reviews of it)
 *  REVIEW : any logged-in member (one review per movie is enforced by the Review entity).
 *
 * @extends Voter<string, Movie>
 */
final class MovieVoter extends Voter
{
    public const EDIT = 'MOVIE_EDIT';
    public const DELETE = 'MOVIE_DELETE';
    public const REVIEW = 'MOVIE_REVIEW';

    public function __construct(private readonly AccessDecisionManagerInterface $accessDecisionManager)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return \in_array($attribute, [self::EDIT, self::DELETE, self::REVIEW], true) && $subject instanceof Movie;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }

        return match ($attribute) {
            self::EDIT => $this->accessDecisionManager->decide($token, [User::ROLE_MODERATOR])
                || (null !== $subject->getAddedBy() && $subject->getAddedBy()->getId() === $user->getId()),
            self::DELETE => $this->accessDecisionManager->decide($token, [User::ROLE_ADMIN]),
            self::REVIEW => true,
            default => false,
        };
    }
}
