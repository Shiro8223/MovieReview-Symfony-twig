<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\DirectorReview;
use App\Entity\Movie;
use App\Entity\Person;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

/**
 * Reviews of directors (seeded, so the data is identical on every run). Some directors are deliberately
 * left unreviewed to demo the empty state and the "unreviewed ranks last" rule.
 */
final class DirectorReviewFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['core'];
    }

    private const SEED = 1895; // the Lumière brothers' first public screening

    private const REVIEWERS = ['alice', 'bob', 'chloe', 'dev', 'erin', 'moderator'];

    /** Directors (by name) with no director reviews in the demo data. */
    private const UNREVIEWED = ['Paul King', 'John Lasseter', 'Michael Curtiz'];

    /** @var array<int, list<array{string, string}>> stars => [headline, body] (original text) */
    private const TEXT = [
        5 => [
            ['A singular voice', 'Nobody else makes films quite like {name}. Every frame of {film} feels considered, and the same confidence runs through their whole career.'],
            ['Never misses', 'I have yet to see a weak film from {name}. They get career-best work out of their casts and always trust the audience to keep up.'],
            ['A master at work', 'Watching {film} again made it obvious: {name} knows exactly where to put the camera and when to hold back. Few directors are this precise.'],
            ['Instant must-watch', 'A new {name} film is an event for me. The sound, the editing and the performances all serve one clear idea, and {film} is the proof.'],
        ],
        4 => [
            ['Consistently excellent', '{name} has a clear style that you recognise within minutes. {film} is my favourite, though not every film reaches that level.'],
            ['Craft you can feel', 'The control of pace and tone in {name}\'s work is remarkable. A couple of their films leave me cold, but the best ones are unforgettable.'],
            ['Reliably rewarding', 'You always get something to think about from {name}. {film} is the high point; a few others are good rather than great.'],
            ['Great with actors', 'What stands out across {name}\'s films is the acting. Even small roles feel lived-in, and {film} has the strongest ensemble of the lot.'],
        ],
        3 => [
            ['Talented but uneven', '{name} clearly has a vision, and {film} shows it at its best. Elsewhere the style can overpower the story for me.'],
            ['Admire more than love', 'I respect what {name} is going for, and {film} is genuinely impressive, but their films rarely move me as much as they seem to move others.'],
        ],
        2 => [
            ['Not my kind of film-maker', 'I can see why people admire {name}, but their films tend to keep me at a distance. {film} is the one I would still recommend.'],
            ['Style over feeling', '{name} has a strong visual signature, yet the characters often feel like pieces on a board. {film} is the exception for me.'],
        ],
    ];

    public function load(ObjectManager $manager): void
    {
        mt_srand(self::SEED);

        // Built from the fixture movies themselves: the in-memory inverse side (Person::$directedMovies)
        // is not populated within the same fixture run.
        /** @var array<string, array{director: Person, films: list<Movie>}> $directors */
        $directors = [];
        foreach (array_keys(CatalogueFixtures::MOVIES) as $i) {
            $movie = $this->getReference('movie-'.$i, Movie::class);
            $director = $movie->getDirector();
            if (null !== $director) {
                $directors[(string) $director->getName()]['director'] = $director;
                $directors[(string) $director->getName()]['films'][] = $movie;
            }
        }
        ksort($directors);
        $created = 0;

        foreach ($directors as $name => ['director' => $director, 'films' => $films]) {
            if (\in_array($name, self::UNREVIEWED, true)) {
                continue;
            }
            $quality = 2.8 + mt_rand(0, 20) / 10;                       // 2.8 .. 4.8
            $count = mt_rand(1, 4);
            $used = [];

            foreach (\array_slice(self::REVIEWERS, mt_rand(0, 2), $count) as $key) {
                $stars = (int) max(2, min(5, round($quality + mt_rand(-8, 8) / 10)));
                // Rotate through the texts per star level so one director's reviews don't repeat each other.
                $options = self::TEXT[$stars];
                $used[$stars] = ($used[$stars] ?? mt_rand(0, \count($options) - 1)) + 1;
                [$headline, $body] = $options[$used[$stars] % \count($options)];
                $standout = $films[mt_rand(0, \count($films) - 1)];

                $review = (new DirectorReview($director, $this->getReference('user-'.$key, User::class)))
                    ->setRating($stars)
                    ->setHeadline($headline)
                    ->setBody(strtr($body, ['{name}' => $name, '{film}' => (string) $standout->getTitle()]))
                    ->setStandoutFilm($standout)
                    ->setCreatedAt(new \DateTimeImmutable(\sprintf('-%d days', mt_rand(2, 200))));
                if (0 !== ++$created % 4) {
                    $review->approve($review->getCreatedAt()); // every fourth waits in the queue
                }
                $manager->persist($review);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [CatalogueFixtures::class, UserFixtures::class];
    }
}
