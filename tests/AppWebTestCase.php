<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Movie;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Shared helpers for functional tests. The database contains the deterministic demo fixtures
 * (see tests/bootstrap.php); each test runs inside a transaction that is rolled back afterwards.
 */
abstract class AppWebTestCase extends WebTestCase
{
    protected KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    protected function em(): EntityManagerInterface
    {
        return static::getContainer()->get(EntityManagerInterface::class);
    }

    protected function user(string $email): User
    {
        $user = $this->em()->getRepository(User::class)->findOneBy(['email' => $email]);
        self::assertNotNull($user, "Fixture user $email missing");

        return $user;
    }

    protected function loginAs(string $email): User
    {
        $user = $this->user($email);
        $this->client->loginUser($user);

        return $user;
    }

    protected function movie(string $slug): Movie
    {
        $movie = $this->em()->getRepository(Movie::class)->findOneBy(['slug' => $slug]);
        self::assertNotNull($movie, "Fixture movie $slug missing");

        return $movie;
    }

    /** Re-reads an entity from the database (bypassing the identity map). */
    protected function reload(Movie $movie): Movie
    {
        $this->em()->clear();

        return $this->movie((string) $movie->getSlug());
    }
}
