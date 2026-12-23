<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\DataFixtures\Showcase\ReviewTextBank;
use App\Entity\DirectorReview;
use App\Entity\Genre;
use App\Entity\Movie;
use App\Entity\Person;
use App\Entity\Review;
use App\Entity\ReviewReport;
use App\Entity\User;
use App\Enum\ReactionType;
use App\Enum\ReportReason;
use App\Service\ImageUploader;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * "Showcase" data set that makes the demo feel busy: 100 more members (5 more moderators, 2 suspended),
 * 100 lesser-known real films (facts from Wikidata, posters from Wikipedia: fixtures/showcase/SOURCES.md),
 * about 1,500 reviews, thousands of reactions, director reviews and watched lists.
 *
 * Loaded by `composer app:reset-db` (all groups). The test suite loads only the "core" group, so the
 * functional tests keep asserting against the small, hand-checked data set.
 *
 * Reactions, watched rows and the cached rating/reaction counters are written with DBAL bulk statements:
 * there are thousands of them, and going through the ORM would hold every one in memory.
 */
final class ShowcaseFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
    private const SEED = 2027;
    private const MEMBERS = 100;
    private const NEW_MODERATORS = 5;
    private const SUSPENDED = 2;

    private const FIRST = ['Amara', 'Ben', 'Carys', 'Dmitri', 'Elif', 'Felix', 'Grace', 'Hiro', 'Ines', 'Jonah', 'Kiran', 'Lena',
        'Malik', 'Nadia', 'Oscar', 'Priya', 'Quinn', 'Rosa', 'Sami', 'Tara', 'Umar', 'Vera', 'Wes', 'Xinyi', 'Yusuf', 'Zoe',
        'Aiden', 'Bea', 'Callum', 'Dara', 'Eva', 'Finn', 'Gemma', 'Harvey', 'Isla', 'Jamal', 'Keira', 'Leo', 'Mei', 'Niall',
        'Olu', 'Paige', 'Rafael', 'Sofia', 'Theo', 'Uma', 'Victor', 'Willa', 'Yara', 'Zain'];
    private const LAST = ['Adeyemi', 'Brooks', 'Castillo', 'Doyle', 'Eriksen', 'Fraser', 'Gallo', 'Hughes', 'Ito', 'Jansen',
        'Kowalski', 'Lindqvist', 'Mensah', 'Novak', 'Okafor', 'Patel', 'Quinlan', 'Rossi', 'Sato', 'Turner', 'Usman', 'Varga',
        'Walsh', 'Xu', 'Yilmaz', 'Zielinski', 'Abbott', 'Barker', 'Chen', 'Dubois', 'Evans', 'Ferreira', 'Grant', 'Hale',
        'Iqbal', 'Jones', 'Khan', 'Lopez', 'Moreau', 'Nakamura'];

    public function __construct(
        #[Autowire('%kernel.project_dir%/fixtures/showcase')]
        private readonly string $dataDir,
        #[Autowire('%app.upload_dir%')]
        private readonly string $uploadDir,
        private readonly Filesystem $filesystem,
        private readonly SluggerInterface $slugger,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public static function getGroups(): array
    {
        return ['showcase'];
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class, CatalogueFixtures::class, ReviewFixtures::class, DirectorReviewFixtures::class, WatchedFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        mt_srand(self::SEED);
        $members = $this->createMembers($manager);
        $movies = $this->createMovies($manager, $members);
        $reviewIds = $this->createReviews($manager, $members, $movies);
        $this->createDirectorReviews($manager, $members, $movies);
        $this->bulkInsertReactions($members, $reviewIds);
        $this->bulkInsertWatched($members);
        $this->refreshCounters();
    }

    /**
     * @return list<User> the new members (active and suspended)
     */
    private function createMembers(ObjectManager $manager): array
    {
        // One hash for every generated account (same demo password): hashing 100 times would take seconds.
        $probe = (new User())->setEmail('probe@cinecritique.test');
        $hash = $this->passwordHasher->hashPassword($probe, UserFixtures::DEMO_PASSWORD);

        $names = [];
        while (\count($names) < self::MEMBERS) {
            $name = self::FIRST[mt_rand(0, \count(self::FIRST) - 1)].' '.self::LAST[mt_rand(0, \count(self::LAST) - 1)];
            $names[$name] = true;
        }

        $members = [];
        $i = 0;
        foreach (array_keys($names) as $name) {
            $joined = new \DateTimeImmutable(\sprintf('-%d days', mt_rand(30, 720)));
            $roles = $i < self::NEW_MODERATORS ? [User::ROLE_MODERATOR] : [];
            $user = (new User())
                ->setEmail(strtolower(str_replace(' ', '.', $name)).'@cinecritique.test')
                ->setDisplayName($name)
                ->setRoles($roles)
                ->setBio(mt_rand(1, 100) <= 60 ? ReviewTextBank::BIOS[mt_rand(0, \count(ReviewTextBank::BIOS) - 1)] : null)
                ->setBanned($i >= self::NEW_MODERATORS && $i < self::NEW_MODERATORS + self::SUSPENDED)
                ->setWatchedPublic(1 === mt_rand(0, 1))
                ->setCreatedAt($joined)
                ->acceptTerms(User::TERMS_VERSION, $joined);
            $user->setPassword($hash);
            $manager->persist($user);
            $members[] = $user;
            ++$i;
        }
        $manager->flush();

        return $members;
    }

    /**
     * @param list<User> $members
     *
     * @return list<Movie> every film (the 30 core films first, then the 100 showcase films)
     */
    private function createMovies(ObjectManager $manager, array $members): array
    {
        /** @var list<array{title: string, year: int, minutes: int, director: string, cast: list<string>, genres: list<string>, synopsis: string, poster: string}> $films */
        $films = json_decode((string) file_get_contents($this->dataDir.'/movies.json'), true, flags: \JSON_THROW_ON_ERROR);

        $genres = [];
        foreach ($manager->getRepository(Genre::class)->findAll() as $genre) {
            $genres[(string) $genre->getName()] = $genre;
        }
        // People are matched by slug, so "José García" and "Jose Garcia" become the same person (slugs are unique).
        $people = [];
        foreach ($manager->getRepository(Person::class)->findAll() as $person) {
            $people[(string) $person->getSlug()] = $person;
        }
        $person = function (string $name) use (&$people, $manager): Person {
            $slug = $this->slugger->slug($name)->lower()->toString();
            if (!isset($people[$slug])) {
                $people[$slug] = (new Person($name))->setSlug($slug);
                $manager->persist($people[$slug]);
            }

            return $people[$slug];
        };

        $movies = [];
        foreach (array_keys(CatalogueFixtures::MOVIES) as $i) {
            $movies[] = $this->getReference('movie-'.$i, Movie::class);
        }

        $active = array_values(array_filter($members, static fn (User $u): bool => !$u->isBanned()));
        foreach ($films as $film) {
            $poster = ImageUploader::POSTERS.'/'.$film['poster'];
            $this->filesystem->copy($this->dataDir.'/posters/'.$film['poster'], $this->uploadDir.'/'.$poster, true);

            $movie = (new Movie())
                ->setTitle(str_replace(' – ', ': ', $film['title']))
                ->setReleaseYear($film['year'])
                ->setRunningTime($film['minutes'])
                ->setSynopsis($film['synopsis'])
                ->setPosterFilename($poster)
                ->setDirector($person($film['director']))
                ->setAddedBy($active[mt_rand(0, \count($active) - 1)])
                ->setCreatedAt(new \DateTimeImmutable(\sprintf('-%d days', mt_rand(1, 540))));
            foreach ($film['cast'] as $actor) {
                $movie->addCastMember($person($actor));
            }
            foreach ($film['genres'] as $g) {
                if (isset($genres[$g])) {
                    $movie->addGenre($genres[$g]);
                }
            }
            $manager->persist($movie);
            $movies[] = $movie;
        }
        $manager->flush();

        return $movies;
    }

    /**
     * @param list<User>  $members
     * @param list<Movie> $movies
     *
     * @return list<int> ids of the new reviews
     */
    private function createReviews(ObjectManager $manager, array $members, array $movies): array
    {
        $coreReviewers = array_map(fn (string $k): User => $this->getReference('user-'.$k, User::class), ['alice', 'bob', 'chloe', 'dev', 'erin', 'moderator', 'admin']);
        $writers = array_values(array_filter([...$members, ...$coreReviewers], static fn (User $u): bool => !$u->isBanned()));

        $taken = [];   // "movieId-userId" pairs that already have a review (core data)
        foreach ($manager->getRepository(Review::class)->findAll() as $existing) {
            $taken[$existing->getMovie()->getId().'-'.$existing->getAuthor()->getId()] = true;
        }

        $created = [];
        $now = new \DateTimeImmutable();
        $coreCount = \count(CatalogueFixtures::MOVIES);
        foreach ($movies as $index => $movie) {
            // Famous films attract more reviews; most obscure films get a handful. Leave a few unreviewed.
            $count = $index < $coreCount ? mt_rand(6, 26) : (mt_rand(1, 10) <= 1 ? 0 : (int) round(2 + 12 * (mt_rand(0, 100) / 100) ** 2));
            $quality = 2.4 + mt_rand(0, 24) / 10;
            $cast = $movie->getCast()->toArray();
            $genre = $movie->getGenres()->first();
            $pool = $writers;
            for ($n = 0; $n < $count && [] !== $pool; ++$n) {
                $pick = mt_rand(0, \count($pool) - 1);
                $author = $pool[$pick];
                array_splice($pool, $pick, 1);
                $key = $movie->getId().'-'.$author->getId();
                if (isset($taken[$key])) {
                    continue;
                }
                $taken[$key] = true;

                $stars = (int) max(1, min(5, round($quality + mt_rand(-12, 12) / 10)));
                $variants = ReviewTextBank::MOVIE[$stars];
                [$headline, $body] = $variants[mt_rand(0, \count($variants) - 1)];
                $actor = $cast[mt_rand(0, max(0, \count($cast) - 1))] ?? null;
                $text = strtr($body, [
                    '{title}' => (string) $movie->getTitle(),
                    '{director}' => (string) $movie->getDirector()?->getName(),
                    '{actor}' => $actor instanceof Person ? (string) $actor->getName() : 'the lead',
                    '{year}' => (string) $movie->getReleaseYear(),
                    '{genre}' => false !== $genre ? strtolower((string) $genre->getName()) : 'genre',
                ]);
                $from = max($movie->getCreatedAt()?->getTimestamp() ?? 0, $author->getCreatedAt()?->getTimestamp() ?? 0);
                $review = (new Review($movie, $author))
                    ->setRating($stars)
                    ->setHeadline($headline)
                    ->setBody($text)
                    ->setContainsSpoilers(0 === mt_rand(0, 9))
                    ->setCreatedAt((new \DateTimeImmutable())->setTimestamp(mt_rand(min($from, $now->getTimestamp() - 3600), $now->getTimestamp() - 3600)));
                if (0 === mt_rand(0, 120)) {
                    $review->hide('Off-topic or abusive.');
                } elseif ($review->getCreatedAt() < $now->modify('-10 days') && 0 !== mt_rand(0, 11)) {
                    $review->approve($review->getCreatedAt()?->modify('+1 day')); // older reviews were mostly checked already
                }
                $manager->persist($review);
                $created[] = $review;
            }
        }
        $manager->flush();
        $this->createReports($manager, $writers, $created);

        return array_map(static fn (Review $r): int => (int) $r->getId(), $created);
    }

    /**
     * About 25 reviews reported by one to three members each (some were approved before: back in the queue).
     *
     * @param list<User>   $reporters
     * @param list<Review> $reviews
     */
    private function createReports(ObjectManager $manager, array $reporters, array $reviews): void
    {
        $reasons = ReportReason::cases();
        $visible = array_values(array_filter($reviews, static fn (Review $r): bool => !$r->isHidden()));
        for ($n = 0; $n < 25 && [] !== $visible; ++$n) {
            $pick = mt_rand(0, \count($visible) - 1);
            $review = $visible[$pick];
            array_splice($visible, $pick, 1);
            $reason = $reasons[mt_rand(0, \count($reasons) - 1)];
            $used = [];
            for ($k = mt_rand(1, 3); $k > 0; --$k) {
                $reporter = $reporters[mt_rand(0, \count($reporters) - 1)];
                if ($reporter === $review->getAuthor() || isset($used[spl_object_id($reporter)])) {
                    continue;
                }
                $used[spl_object_id($reporter)] = true;
                $manager->persist(new ReviewReport($review, $reporter, $reason));
                $review->registerReport();
            }
        }
        $manager->flush();
    }

    /**
     * @param list<User>  $members
     * @param list<Movie> $movies
     */
    private function createDirectorReviews(ObjectManager $manager, array $members, array $movies): void
    {
        $taken = [];
        foreach ($manager->getRepository(DirectorReview::class)->findAll() as $existing) {
            $taken[$existing->getDirector()->getId().'-'.$existing->getAuthor()->getId()] = true;
        }
        $films = [];
        foreach ($movies as $movie) {
            $director = $movie->getDirector();
            if (null !== $director) {
                $films[(int) $director->getId()]['director'] = $director;
                $films[(int) $director->getId()]['films'][] = $movie;
            }
        }
        $active = array_values(array_filter($members, static fn (User $u): bool => !$u->isBanned()));
        foreach ($films as ['director' => $director, 'films' => $directed]) {
            for ($n = mt_rand(0, 5); $n > 0; --$n) {
                $author = $active[mt_rand(0, \count($active) - 1)];
                $key = $director->getId().'-'.$author->getId();
                if (isset($taken[$key])) {
                    continue;
                }
                $taken[$key] = true;
                [$headline, $body] = ReviewTextBank::DIRECTOR[mt_rand(0, \count(ReviewTextBank::DIRECTOR) - 1)];
                $review = (new DirectorReview($director, $author))
                    ->setRating(mt_rand(2, 5))
                    ->setHeadline($headline)
                    ->setBody(strtr($body, ['{name}' => (string) $director->getName()]))
                    ->setStandoutFilm($directed[mt_rand(0, \count($directed) - 1)])
                    ->setCreatedAt(new \DateTimeImmutable(\sprintf('-%d days', mt_rand(1, 400))));
                if (0 !== mt_rand(0, 5)) {
                    $review->approve($review->getCreatedAt());
                }
                $manager->persist($review);
            }
        }
        $manager->flush();
    }

    /**
     * Reactions from the new members on every review (core and showcase). Only new members react, so the
     * (review, user) unique key can never clash with the core data set.
     *
     * @param list<User> $members
     * @param list<int>  $newReviewIds
     */
    private function bulkInsertReactions(array $members, array $newReviewIds): void
    {
        $db = $this->connection();
        $reactors = array_values(array_filter($members, static fn (User $u): bool => !$u->isBanned()));
        /** @var list<array{id: int|string, author_id: int|string, created_at: string}> $reviews */
        $reviews = $db->fetchAllAssociative('SELECT id, author_id, created_at FROM review WHERE hidden = 0');
        $types = [ReactionType::Like, ReactionType::Like, ReactionType::Like, ReactionType::Love, ReactionType::Love, ReactionType::Funny, ReactionType::Wow, ReactionType::Sad];

        $rows = [];
        foreach ($reviews as $review) {
            // Skewed: most reviews get a few reactions, some get lots.
            $count = (int) round(28 * (mt_rand(0, 100) / 100) ** 2.2);
            $pool = $reactors;
            for ($n = 0; $n < $count && [] !== $pool; ++$n) {
                $pick = mt_rand(0, \count($pool) - 1);
                $user = $pool[$pick];
                array_splice($pool, $pick, 1);
                if ((int) $review['author_id'] === $user->getId()) {
                    continue;
                }
                $rows[] = [(int) $review['id'], (int) $user->getId(), $types[mt_rand(0, \count($types) - 1)]->value, $review['created_at']];
            }
        }
        $this->insertRows('review_reaction', ['review_id', 'user_id', 'type', 'created_at'], $rows);
    }

    /**
     * Watched lists: every reviewed film (reviews imply watched) plus 5-25 extra films for each new member.
     *
     * @param list<User> $members
     */
    private function bulkInsertWatched(array $members): void
    {
        $db = $this->connection();
        $seen = [];
        foreach ($db->fetchAllAssociative('SELECT user_id, movie_id FROM watched_film') as $row) {
            $seen[$row['user_id'].'-'.$row['movie_id']] = true;
        }
        $rows = [];
        foreach ($db->fetchAllAssociative('SELECT author_id, movie_id, created_at FROM review') as $row) {
            $key = $row['author_id'].'-'.$row['movie_id'];
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $rows[] = [(int) $row['author_id'], (int) $row['movie_id'], $row['created_at']];
            }
        }
        $movieIds = array_map('intval', $db->fetchFirstColumn('SELECT id FROM movie'));
        foreach ($members as $user) {
            for ($n = mt_rand(5, 25); $n > 0; --$n) {
                $movieId = $movieIds[mt_rand(0, \count($movieIds) - 1)];
                $key = $user->getId().'-'.$movieId;
                if (!isset($seen[$key])) {
                    $seen[$key] = true;
                    $rows[] = [(int) $user->getId(), $movieId, (new \DateTimeImmutable(\sprintf('-%d days', mt_rand(1, 365))))->format('Y-m-d H:i:s')];
                }
            }
        }
        $this->insertRows('watched_film', ['user_id', 'movie_id', 'watched_at'], $rows);
    }

    /** Recomputes the cached counters the ORM listeners would normally maintain (fixtures bypass them). */
    private function refreshCounters(): void
    {
        $db = $this->connection();
        $db->executeStatement('UPDATE review SET reaction_count = (SELECT COUNT(*) FROM review_reaction x WHERE x.review_id = review.id)');
        $db->executeStatement('UPDATE movie SET review_count = (SELECT COUNT(*) FROM review r WHERE r.movie_id = movie.id AND r.hidden = 0),
            average_rating = (SELECT AVG(r.rating) FROM review r WHERE r.movie_id = movie.id AND r.hidden = 0)');
    }

    /**
     * @param list<string>           $columns
     * @param list<list<int|string>> $rows
     */
    private function insertRows(string $table, array $columns, array $rows): void
    {
        $db = $this->connection();
        $db->beginTransaction();
        foreach (array_chunk($rows, 200) as $chunk) {
            $placeholders = implode(', ', array_fill(0, \count($chunk), '('.implode(', ', array_fill(0, \count($columns), '?')).')'));
            $db->executeStatement(\sprintf('INSERT INTO %s (%s) VALUES %s', $table, implode(', ', $columns), $placeholders), array_merge(...$chunk));
        }
        $db->commit();
    }

    private function connection(): Connection
    {
        return $this->entityManager->getConnection();
    }
}
