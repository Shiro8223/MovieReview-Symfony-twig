<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Movie;
use App\Entity\Review;
use App\Entity\User;
use App\Entity\WatchedFilm;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

/**
 * Watched lists (seeded): every reviewed film is watched (a day before the review), plus a few films each member
 * watched without reviewing. Alice and Bob show their lists publicly; the others keep them private.
 */
final class WatchedFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['core'];
    }

    private const SEED = 1927; // The Jazz Singer

    private const PUBLIC_LISTS = ['alice', 'bob'];

    public function load(ObjectManager $manager): void
    {
        mt_srand(self::SEED);
        $seen = [];

        foreach ($manager->getRepository(Review::class)->findAll() as $review) {
            $user = $review->getAuthor();
            $movie = $review->getMovie();
            $seen[$user->getId().'-'.$movie->getId()] = true;
            $manager->persist(new WatchedFilm($user, $movie, $review->getCreatedAt()?->modify('-1 day')));
        }

        $members = ['alice', 'bob', 'chloe', 'dev', 'erin', 'moderator'];
        $movieCount = \count(CatalogueFixtures::MOVIES);
        foreach ($members as $key) {
            $user = $this->getReference('user-'.$key, User::class);
            $user->setWatchedPublic(\in_array($key, self::PUBLIC_LISTS, true));
            for ($n = 0; $n < 4; ++$n) {
                $movie = $this->getReference('movie-'.mt_rand(0, $movieCount - 1), Movie::class);
                $id = $user->getId().'-'.$movie->getId();
                if (!isset($seen[$id])) {
                    $seen[$id] = true;
                    $manager->persist(new WatchedFilm($user, $movie, new \DateTimeImmutable(\sprintf('-%d days', mt_rand(1, 120)))));
                }
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [ReviewFixtures::class, CatalogueFixtures::class, UserFixtures::class];
    }
}
