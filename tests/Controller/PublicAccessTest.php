<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Tests\AppWebTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Core requirement: non-authenticated users can VIEW reviews but cannot write/edit/delete them.
 */
final class PublicAccessTest extends AppWebTestCase
{
    #[DataProvider('publicPages')]
    public function testAnonymousVisitorsCanBrowse(string $url, string $expectedText): void
    {
        $this->client->request('GET', $url);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', $expectedText);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function publicPages(): iterable
    {
        yield 'browse' => ['/movies', 'Browse movies'];
        yield 'movie page with reviews' => ['/movies/heat-1995', 'Michael Mann'];
        yield 'latest reviews' => ['/reviews', 'Latest reviews'];
    }

    #[DataProvider('protectedPages')]
    public function testAnonymousVisitorsAreSentToLogin(string $method, string $url): void
    {
        $this->client->request($method, $url);

        self::assertResponseRedirects('/login');
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function protectedPages(): iterable
    {
        yield 'write review' => ['GET', '/movies/heat-1995/review'];
        yield 'edit review' => ['GET', '/reviews/1/edit'];
        yield 'delete review' => ['POST', '/reviews/1/delete'];
    }

    public function testAnonymousVisitorsSeeNoWriteControls(): void
    {
        $crawler = $this->client->request('GET', '/movies/heat-1995');

        self::assertSelectorExists('a[href="/login"].btn-warning', 'Shows "Log in to review" instead of a review form');
        self::assertCount(0, $crawler->filter('form[action$="/delete"]'));
        self::assertCount(0, $crawler->filter('a[href$="/edit"]'));
    }
}
