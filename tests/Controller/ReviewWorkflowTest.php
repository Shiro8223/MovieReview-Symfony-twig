<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Review;
use App\Tests\AppWebTestCase;

/**
 * Core + intermediate requirements: create / view / edit / delete reviews, several users per movie,
 * and the cached rating staying correct through every change.
 */
final class ReviewWorkflowTest extends AppWebTestCase
{
    private const UNREVIEWED = 'paddington-2-2017'; // has no reviews in the fixtures

    public function testFullReviewLifecycleKeepsTheMovieRatingInSync(): void
    {
        $this->loginAs('alice@cinecritique.test');

        // CREATE
        $this->client->request('GET', '/movies/'.self::UNREVIEWED.'/review');
        $this->client->submitForm('Publish review', [
            'review[rating]' => '4',
            'review[headline]' => 'Marmalade and mayhem',
            'review[body]' => 'A genuinely joyful film with a fantastic villain turn and real warmth throughout.',
        ]);
        self::assertResponseRedirects();
        $this->client->followRedirect();
        self::assertSelectorTextContains('.alert-success', 'Your review is live');
        self::assertSelectorTextContains('.review-card', 'Marmalade and mayhem');

        $movie = $this->reload($this->movie(self::UNREVIEWED));
        self::assertSame(1, $movie->getReviewCount());
        self::assertSame(4.0, $movie->getAverageRating());

        // A second visit to "write a review" goes to the existing review instead (one review per user per movie).
        $this->client->request('GET', '/movies/'.self::UNREVIEWED.'/review');
        self::assertResponseRedirects();
        self::assertStringContainsString('/edit', (string) $this->client->getResponse()->headers->get('Location'));

        // EDIT
        $this->client->followRedirect();
        $this->client->submitForm('Save changes', ['review[rating]' => '2']);
        $this->client->followRedirect();
        self::assertSame(2.0, $this->reload($movie)->getAverageRating());

        // DELETE
        $crawler = $this->client->request('GET', '/movies/'.self::UNREVIEWED);
        $this->client->submit($crawler->filter('form[action$="/delete"]')->form());
        $this->client->followRedirect();
        self::assertSelectorTextContains('.alert-success', 'The review was deleted.');

        $movie = $this->reload($movie);
        self::assertSame(0, $movie->getReviewCount());
        self::assertNull($movie->getAverageRating());
    }

    public function testMultipleUsersCanReviewTheSameMovie(): void
    {
        foreach (['alice@cinecritique.test' => 5, 'bob@cinecritique.test' => 2] as $email => $stars) {
            $this->loginAs($email);
            $this->client->request('GET', '/movies/'.self::UNREVIEWED.'/review');
            $this->client->submitForm('Publish review', [
                'review[rating]' => (string) $stars,
                'review[headline]' => 'Review by '.$email,
                'review[body]' => str_repeat('An honest opinion about this film. ', 2),
            ]);
            self::assertResponseRedirects();
        }

        $movie = $this->reload($this->movie(self::UNREVIEWED));
        self::assertSame(2, $movie->getReviewCount());
        self::assertSame(3.5, $movie->getAverageRating());
    }

    public function testUsersCannotEditOrDeleteSomeoneElsesReview(): void
    {
        $review = $this->firstReviewBy('alice@cinecritique.test');
        $this->loginAs('bob@cinecritique.test');

        $this->client->request('GET', '/reviews/'.$review->getId().'/edit');
        self::assertResponseStatusCodeSame(403);

        $this->client->request('POST', '/reviews/'.$review->getId().'/delete', ['_token' => 'irrelevant']);
        self::assertResponseStatusCodeSame(403);
    }

    public function testModeratorCanHideAReviewAndItStopsCounting(): void
    {
        // The "All" view lists newest first, so the newest visible review is on page 1.
        $review = $this->em()->getRepository(Review::class)->findOneBy(['hidden' => false], ['createdAt' => 'DESC']);
        self::assertNotNull($review);
        $movie = $review->getMovie();
        $author = (string) $review->getAuthor()->getEmail();
        $countBefore = $movie->getReviewCount();

        $this->loginAs('mod@cinecritique.test');
        $crawler = $this->client->request('GET', '/moderation?filter=all');
        self::assertResponseIsSuccessful();

        $form = $crawler->filter(\sprintf('form[action="/moderation/reviews/%d/visibility"]', $review->getId()))->form(['note' => 'Off-topic']);
        $this->client->submit($form);
        $this->client->followRedirect();
        self::assertSelectorTextContains('.alert-success', 'Review hidden');

        $movie = $this->reload($movie);
        self::assertSame($countBefore - 1, $movie->getReviewCount());

        // Other members no longer see it; the author still does, with the moderator's note.
        $other = 'bob@cinecritique.test' === $author ? 'chloe@cinecritique.test' : 'bob@cinecritique.test';
        $this->loginAs($other);
        $this->client->request('GET', '/movies/'.$movie->getSlug().'?sort=newest');
        self::assertSelectorNotExists('#review-'.$review->getId());

        $this->loginAs($author);
        $this->client->request('GET', '/movies/'.$movie->getSlug().'?sort=newest');
        self::assertSelectorTextContains('#review-'.$review->getId(), 'Off-topic');
    }

    public function testReactionsAddSwitchAndRemoveOverJson(): void
    {
        $review = $this->firstReviewBy('alice@cinecritique.test');
        $before = $review->getReactionCount();
        $reactor = $this->findNonReactor($review);
        $this->loginAs($reactor);

        // Fetch a real token by rendering the movie page, then post like the Stimulus controller does.
        $crawler = $this->client->request('GET', '/movies/'.$review->getMovie()->getSlug().'?sort=newest');
        $form = $crawler->filter(\sprintf('form[action="/reviews/%d/react"]', $review->getId()));
        self::assertCount(5, $form->filter('button[name="type"]'), 'One button per reaction type (max 5)');
        $token = $form->filter('input[name="_token"]')->attr('value');

        $react = function (string $type) use ($review, $token): array {
            $this->client->request('POST', '/reviews/'.$review->getId().'/react', ['_token' => $token, 'type' => $type], [], ['HTTP_ACCEPT' => 'application/json']);
            self::assertResponseIsSuccessful();

            return json_decode((string) $this->client->getResponse()->getContent(), true);
        };

        $added = $react('love');
        self::assertSame('love', $added['mine']);
        self::assertSame($before + 1, $added['total']);
        self::assertSame(['like', 'love', 'funny', 'wow', 'sad'], array_keys($added['counts']));

        // A different type switches the member's single reaction; the total does not change.
        $switched = $react('funny');
        self::assertSame('funny', $switched['mine']);
        self::assertSame($before + 1, $switched['total']);
        self::assertSame($added['counts']['love'] - 1, $switched['counts']['love']);
        self::assertSame($added['counts']['funny'] + 1, $switched['counts']['funny']);

        // The same type again removes it.
        $removed = $react('funny');
        self::assertNull($removed['mine']);
        self::assertSame($before, $removed['total']);
        self::assertSame(array_sum($removed['counts']), $removed['total'], 'Cached total matches the per-type counts');
    }

    private function firstReviewBy(string $email): Review
    {
        $review = $this->em()->getRepository(Review::class)->findOneBy(['author' => $this->user($email), 'hidden' => false], ['id' => 'ASC']);
        self::assertNotNull($review);

        return $review;
    }

    private function findNonReactor(Review $review): string
    {
        $reactorIds = array_map(static fn ($r) => $r->getUser()->getId(), $review->getReactions()->toArray());
        foreach (['bob', 'chloe', 'dev', 'erin', 'moderator', 'admin'] as $key) {
            $email = 'moderator' === $key ? 'mod@cinecritique.test' : $key.'@cinecritique.test';
            if (!\in_array($this->user($email)->getId(), $reactorIds, true)) {
                return $email;
            }
        }
        self::fail('Every fixture user already reacted to this review.');
    }
}
