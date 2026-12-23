<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Movie;
use App\Entity\Review;
use App\Entity\ReviewReaction;
use App\Entity\ReviewReport;
use App\Entity\User;
use App\Enum\ReactionType;
use App\Enum\ReportReason;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

/**
 * Reviews and reactions, generated from a seeded random sequence so the demo data is identical on
 * every run (and therefore safe to assert against in functional tests).
 */
final class ReviewFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['core'];
    }

    private const SEED = 2026;

    /** Movies (by index in CatalogueFixtures::MOVIES) left without reviews, to demo empty states. */
    private const UNREVIEWED = [21, 25, 28];

    private const REVIEWERS = ['alice', 'bob', 'chloe', 'dev', 'erin', 'moderator', 'admin'];

    /** @var array<int, list<array{string, string}>> stars => [headline, body] (original text) */
    private const TEXT = [
        5 => [
            ['An absolute masterpiece', '{title} is the kind of film that reminds you why cinema matters. {director} controls every scene with total confidence, and {actor} gives a performance I will be thinking about for weeks. Not a wasted minute.'],
            ['Perfect from start to finish', 'I have seen {title} three times now and it keeps getting better. The pacing, the score and the way {director} builds tension are all flawless. {actor} is extraordinary.'],
            ['Lives up to the hype', 'I went in with sky-high expectations and {title} still exceeded them. {actor} is simply magnetic, and the final act left the whole audience silent.'],
            ['Instantly one of my favourites', 'Walked out of {title} buzzing. It is funny, moving and clever all at once, and {actor} carries it effortlessly. Watch it on the biggest screen you can find.'],
        ],
        4 => [
            ['Excellent, with tiny flaws', '{title} is superb for most of its running time. {actor} is terrific and {director} has a real eye for a memorable image. The middle act sags slightly, but the ending more than makes up for it.'],
            ['Really strong film', 'A confident, well-crafted piece of work. {director} knows exactly what story they want to tell, and {actor} sells every moment. I would happily watch {title} again.'],
            ['Smart and satisfying', '{title} trusts its audience, which I loved. {director} keeps several plates spinning and lands nearly all of them; {actor} is the standout.'],
            ['Great night at the movies', 'Gripping and beautifully shot. {title} does not quite reach greatness for me, but the craft on display is undeniable and {actor} is magnetic.'],
        ],
        3 => [
            ['Good, not great', '{title} has some brilliant set pieces, but I never fully connected with the characters. {actor} does well with what they are given. Worth a watch, just not the classic people promised me.'],
            ['Mixed feelings', 'Parts of {title} are wonderful and parts dragged. The direction from {director} is stylish, but the story kept me at arm\'s length. A solid three stars.'],
        ],
        2 => [
            ['Not for me', 'I wanted to love {title} but found it slow and oddly cold. {actor} tries hard, and there are a couple of striking scenes, but overall it left me checking my watch.'],
            ['Style over substance', 'Gorgeous to look at, but {title} felt hollow. {director} clearly had a vision; I just did not share it. Others may get more out of it than I did.'],
        ],
        1 => [
            ['Overrated, sorry', 'I know {title} is beloved, but it simply did not work for me. The plot felt thin and I could not believe in the characters. Glad others enjoy it, though.'],
        ],
    ];

    public function load(ObjectManager $manager): void
    {
        mt_srand(self::SEED);
        $now = new \DateTimeImmutable();

        /** @var list<User> $voters */
        $voters = array_map(fn (string $k): User => $this->getReference('user-'.$k, User::class), self::REVIEWERS);

        $created = 0;
        /** @var list<Review> $all */
        $all = [];
        foreach (array_keys(CatalogueFixtures::MOVIES) as $i) {
            if (\in_array($i, self::UNREVIEWED, true)) {
                continue;
            }
            $movie = $this->getReference('movie-'.$i, Movie::class);

            // Each film gets its own "true quality" so ratings differ meaningfully between films.
            $quality = 2.6 + mt_rand(0, 22) / 10;          // 2.6 .. 4.8
            $reviewers = \array_slice($this->shuffled(self::REVIEWERS), 0, mt_rand(1, 6));

            $ratings = [];
            $used = [];   // per-star counter so reviews of one film don't repeat the same text
            foreach ($reviewers as $j => $key) {
                $author = $this->getReference('user-'.$key, User::class);
                $stars = (int) max(1, min(5, round($quality + (mt_rand(-10, 10) / 10))));
                $ratings[] = $stars;

                $used[$stars] = ($used[$stars] ?? -1) + 1;
                $review = $this->makeReview($movie, $author, $stars, $i + $used[$stars], $j);
                $review->setCreatedAt($movie->getCreatedAt()?->modify(\sprintf('+%d days', 2 + $j * mt_rand(3, 12))) ?? $now);
                if ($review->getCreatedAt() > $now) {
                    $review->setCreatedAt($now->modify('-1 day'));
                }
                // Moderation queue demo: most reviews were already checked; every fifth still waits.
                if (0 !== ++$created % 5) {
                    $review->approve($review->getCreatedAt());
                }
                $manager->persist($review);
                $all[] = $review;

                // Some readers react; positive reactions are more common than "sad" ones.
                $reacted = 0;
                foreach ($voters as $voter) {
                    if ($voter !== $author && mt_rand(1, 100) <= 40) {
                        $manager->persist(new ReviewReaction($review, $voter, $this->randomReaction()));
                        ++$reacted;
                    }
                }
                $review->setReactionCount($reacted);
            }

            // Fixtures bypass ReviewManager, so set the cached aggregate directly.
            $movie->updateRatingStats(\count($ratings), array_sum($ratings) / \count($ratings));
        }

        // One spam review, already hidden by the moderator, to demo the moderation workflow.
        $spam = (new Review($this->getReference('movie-1', Movie::class), $this->getReference('user-spammer', User::class)))
            ->setRating(1)
            ->setHeadline('CLICK HERE FOR FREE MOVIES!!!')
            ->setBody('Best site for free movie downloads, visit my link now for unlimited streaming of every film!!!')
            ->hide('Spam / advertising.');
        $manager->persist($spam);

        // Two members reported an approved review: it is back in the queue, flagged.
        $reported = $all[3];
        foreach (['erin', 'dev'] as $key) {
            $reporter = $this->getReference('user-'.$key, User::class);
            if ($reporter !== $reported->getAuthor()) {
                $manager->persist(new ReviewReport($reported, $reporter, ReportReason::OffTopic));
                $reported->registerReport();
            }
        }

        $manager->flush();
    }

    private function makeReview(Movie $movie, User $author, int $stars, int $variant, int $actorIndex): Review
    {
        $options = self::TEXT[$stars];
        [$headline, $body] = $options[$variant % \count($options)];
        $cast = $movie->getCast()->toArray();
        $actor = $cast[$actorIndex % max(1, \count($cast))] ?? null;

        $replace = [
            '{title}' => (string) $movie->getTitle(),
            '{director}' => (string) $movie->getDirector()?->getName(),
            '{actor}' => null !== $actor ? (string) $actor->getName() : 'the lead',
        ];

        return (new Review($movie, $author))
            ->setRating($stars)
            ->setHeadline($headline)
            ->setBody(strtr($body, $replace))
            ->setContainsSpoilers(0 === mt_rand(0, 6));
    }

    /** Weighted pick: like 40%, love 25%, funny 15%, wow 12%, sad 8%. */
    private function randomReaction(): ReactionType
    {
        $roll = mt_rand(1, 100);

        return match (true) {
            $roll <= 40 => ReactionType::Like,
            $roll <= 65 => ReactionType::Love,
            $roll <= 80 => ReactionType::Funny,
            $roll <= 92 => ReactionType::Wow,
            default => ReactionType::Sad,
        };
    }

    /**
     * Fisher-Yates shuffle driven explicitly by mt_rand, so the order is reproducible from SEED.
     *
     * @param list<string> $items
     *
     * @return list<string>
     */
    private function shuffled(array $items): array
    {
        for ($i = \count($items) - 1; $i > 0; --$i) {
            $j = mt_rand(0, $i);
            [$items[$i], $items[$j]] = [$items[$j], $items[$i]];
        }

        return array_values($items);
    }

    public function getDependencies(): array
    {
        return [CatalogueFixtures::class];
    }
}
