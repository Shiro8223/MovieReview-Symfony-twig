<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Demo accounts. Every account uses the password in DEMO_PASSWORD (documented in the README).
 */
final class UserFixtures extends Fixture implements FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['core'];
    }

    public const DEMO_PASSWORD = 'Cinema-Demo-2026';

    /** reference key => [email, display name, roles, bio, banned] */
    public const USERS = [
        'admin' => ['admin@cinecritique.test', 'Ada Admin', [User::ROLE_ADMIN], 'Runs the projector room. Will watch anything by Kurosawa.', false],
        'moderator' => ['mod@cinecritique.test', 'Morgan Mod', [User::ROLE_MODERATOR], 'Keeps the comments civil and the spoilers tagged.', false],
        'alice' => ['alice@cinecritique.test', 'Alice Reel', [], 'Sci-fi devotee and a sucker for practical effects.', false],
        'bob' => ['bob@cinecritique.test', 'Bob Popcorn', [], 'Here for the action scenes, staying for the soundtrack.', false],
        'chloe' => ['chloe@cinecritique.test', 'Chloe Frames', [], 'Cinematography nerd. Will pause to admire a shot.', false],
        'dev' => ['dev@cinecritique.test', 'Dev Noir', [], 'Crime films, rainy streets, morally grey detectives.', false],
        'erin' => ['erin@cinecritique.test', 'Erin Credits', [], 'Always stays until the very end of the credits.', false],
        'spammer' => ['spam@cinecritique.test', 'Totally Real Critic', [], null, true],
    ];

    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $joined = new \DateTimeImmutable('-14 months');

        foreach (self::USERS as $key => [$email, $name, $roles, $bio, $banned]) {
            $user = (new User())
                ->setEmail($email)
                ->setDisplayName($name)
                ->setRoles($roles)
                ->setBio($bio)
                ->setBanned($banned)
                ->setCreatedAt($joined);
            $user->setPassword($this->passwordHasher->hashPassword($user, self::DEMO_PASSWORD));

            $manager->persist($user);
            $this->addReference('user-'.$key, $user);
            $joined = $joined->modify('+3 weeks');
        }

        $manager->flush();
    }
}
