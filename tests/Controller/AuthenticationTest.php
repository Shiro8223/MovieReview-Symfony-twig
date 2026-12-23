<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\DataFixtures\UserFixtures;
use App\Entity\User;
use App\Tests\AppWebTestCase;

/**
 * Core requirement: users can register, log in and log out.
 */
final class AuthenticationTest extends AppWebTestCase
{
    public function testRegistrationCreatesAHashedAccountAndLogsTheUserIn(): void
    {
        $this->client->request('GET', '/register');
        $this->client->submitForm('Create account', [
            'registration_form[email]' => 'New.Member@Example.com',
            'registration_form[displayName]' => 'New Member',
            'registration_form[plainPassword][first]' => 'Correct-Horse-Battery-42',
            'registration_form[plainPassword][second]' => 'Correct-Horse-Battery-42',
            'registration_form[agreeTerms]' => true,
        ]);

        self::assertResponseRedirects('/');
        $this->client->followRedirect();
        self::assertSelectorTextContains('.alert-success', 'Welcome to CineCritique, New Member!');
        self::assertSelectorTextContains('nav', 'New Member');

        $user = $this->em()->getRepository(User::class)->findOneBy(['email' => 'new.member@example.com']);
        self::assertNotNull($user, 'E-mail is normalised to lower case');
        self::assertNotSame('Correct-Horse-Battery-42', $user->getPassword(), 'Password must be stored hashed');
        self::assertSame(['ROLE_USER'], $user->getRoles());
        self::assertSame(User::TERMS_VERSION, $user->getTermsVersion(), 'Consent to the terms is recorded (UK GDPR Art. 7(1))');
        self::assertNotNull($user->getTermsAcceptedAt());
    }

    public function testLoginAndLogout(): void
    {
        $this->client->request('GET', '/login');
        $this->client->submitForm('Log in', [
            '_username' => 'alice@cinecritique.test',
            '_password' => UserFixtures::DEMO_PASSWORD,
        ]);

        self::assertResponseRedirects('/');
        $crawler = $this->client->followRedirect();
        self::assertSelectorTextContains('nav', 'Alice Reel');

        $this->client->click($crawler->selectLink('Log out')->link());
        $this->client->followRedirect();
        self::assertSelectorTextContains('nav', 'Log in');
    }

    public function testWrongPasswordIsRejected(): void
    {
        $this->client->request('GET', '/login');
        $this->client->submitForm('Log in', ['_username' => 'alice@cinecritique.test', '_password' => 'wrong-password']);
        $this->client->followRedirect();

        self::assertSelectorTextContains('.alert-danger', 'Invalid credentials.');
    }

    public function testSuspendedAccountCannotLogIn(): void
    {
        $this->client->request('GET', '/login');
        $this->client->submitForm('Log in', ['_username' => 'spam@cinecritique.test', '_password' => UserFixtures::DEMO_PASSWORD]);
        $this->client->followRedirect();

        self::assertSelectorTextContains('.alert-danger', 'This account has been suspended');
    }
}
