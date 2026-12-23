<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Genre;
use App\Entity\Movie;
use App\Entity\Person;
use App\Entity\User;
use App\Service\ImageUploader;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * Genres, people and movies. Film facts (year, director, principal cast, running time) are real;
 * the one-line synopses are original summaries written for this demo.
 *
 * Posters come from fixtures/posters/<slug>.jpg (sources and licences in fixtures/posters/SOURCES.md) and
 * are copied into the uploads directory, exactly where ImageUploader would have stored a member's upload.
 */
final class CatalogueFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['core'];
    }

    public function __construct(
        #[Autowire('%kernel.project_dir%/fixtures/posters')]
        private readonly string $posterSourceDir,
        #[Autowire('%app.upload_dir%')]
        private readonly string $uploadDir,
        private readonly Filesystem $filesystem,
        private readonly SluggerInterface $slugger,
    ) {
    }

    public const GENRES = ['Action', 'Animation', 'Comedy', 'Crime', 'Drama', 'Family', 'Fantasy', 'Horror', 'Romance', 'Sci-Fi', 'Thriller', 'War', 'Musical'];

    /** title, year, minutes, director, cast, genres, synopsis */
    public const MOVIES = [
        ['The Godfather', 1972, 175, 'Francis Ford Coppola', ['Marlon Brando', 'Al Pacino', 'James Caan', 'Diane Keaton'], ['Crime', 'Drama'], 'A reluctant son is drawn into his family\'s criminal empire as rival families circle.'],
        ['Heat', 1995, 170, 'Michael Mann', ['Al Pacino', 'Robert De Niro', 'Val Kilmer'], ['Crime', 'Thriller', 'Action'], 'A meticulous thief and an obsessive detective discover they are mirror images of each other.'],
        ['Inception', 2010, 148, 'Christopher Nolan', ['Leonardo DiCaprio', 'Joseph Gordon-Levitt', 'Elliot Page', 'Tom Hardy'], ['Sci-Fi', 'Action', 'Thriller'], 'A specialist in stealing secrets from dreams is hired to plant an idea instead.'],
        ['The Dark Knight', 2008, 152, 'Christopher Nolan', ['Christian Bale', 'Heath Ledger', 'Aaron Eckhart'], ['Action', 'Crime', 'Drama'], 'Gotham\'s vigilante faces an agent of chaos who wants to prove anyone can be corrupted.'],
        ['Oppenheimer', 2023, 180, 'Christopher Nolan', ['Cillian Murphy', 'Emily Blunt', 'Robert Downey Jr.'], ['Drama'], 'The physicist who led the race to build the atomic bomb wrestles with what he has unleashed.'],
        ['Spirited Away', 2001, 125, 'Hayao Miyazaki', ['Rumi Hiiragi', 'Miyu Irino'], ['Animation', 'Fantasy', 'Family'], 'A girl trapped in a bathhouse for spirits must work to free herself and her parents.'],
        ['Parasite', 2019, 132, 'Bong Joon Ho', ['Song Kang-ho', 'Lee Sun-kyun', 'Cho Yeo-jeong', 'Choi Woo-shik'], ['Thriller', 'Drama', 'Comedy'], 'A struggling family schemes its way into the household of a wealthy one, with unforeseen results.'],
        ['Pulp Fiction', 1994, 154, 'Quentin Tarantino', ['John Travolta', 'Uma Thurman', 'Samuel L. Jackson', 'Bruce Willis'], ['Crime', 'Drama'], 'Interlocking stories of hitmen, a boxer and a gangster\'s wife collide across Los Angeles.'],
        ['The Shawshank Redemption', 1994, 142, 'Frank Darabont', ['Tim Robbins', 'Morgan Freeman'], ['Drama'], 'A banker serving a life sentence finds friendship and hope over decades inside prison walls.'],
        ['Alien', 1979, 117, 'Ridley Scott', ['Sigourney Weaver', 'Tom Skerritt', 'John Hurt'], ['Horror', 'Sci-Fi'], 'The crew of a commercial spaceship answers a distress call and brings something back aboard.'],
        ['Blade Runner', 1982, 117, 'Ridley Scott', ['Harrison Ford', 'Rutger Hauer', 'Sean Young'], ['Sci-Fi', 'Thriller'], 'A weary hunter of artificial humans begins to question what makes anyone human.'],
        ['Toy Story', 1995, 81, 'John Lasseter', ['Tom Hanks', 'Tim Allen'], ['Animation', 'Family', 'Comedy'], 'A cowboy doll feels threatened when a flashy space-ranger toy becomes the new favourite.'],
        ['Get Out', 2017, 104, 'Jordan Peele', ['Daniel Kaluuya', 'Allison Williams', 'Catherine Keener'], ['Horror', 'Thriller'], 'A weekend visit to meet his girlfriend\'s parents grows more unsettling by the hour.'],
        ['Mad Max: Fury Road', 2015, 120, 'George Miller', ['Tom Hardy', 'Charlize Theron', 'Nicholas Hoult'], ['Action', 'Sci-Fi'], 'In a desert wasteland, a rebel driver and a drifter flee a tyrant in a relentless chase.'],
        ['La La Land', 2016, 128, 'Damien Chazelle', ['Ryan Gosling', 'Emma Stone'], ['Musical', 'Romance', 'Drama'], 'A jazz pianist and an aspiring actress fall for each other while chasing their dreams.'],
        ['Whiplash', 2014, 106, 'Damien Chazelle', ['Miles Teller', 'J.K. Simmons'], ['Drama', 'Musical'], 'A young drummer is pushed to breaking point by a ferociously demanding conductor.'],
        ['Amélie', 2001, 122, 'Jean-Pierre Jeunet', ['Audrey Tautou', 'Mathieu Kassovitz'], ['Comedy', 'Romance'], 'A shy Parisian waitress secretly sets about improving the lives of those around her.'],
        ['Saving Private Ryan', 1998, 169, 'Steven Spielberg', ['Tom Hanks', 'Matt Damon', 'Tom Sizemore'], ['War', 'Drama'], 'After D-Day, a squad is sent behind enemy lines to bring one paratrooper home.'],
        ['Jaws', 1975, 124, 'Steven Spielberg', ['Roy Scheider', 'Robert Shaw', 'Richard Dreyfuss'], ['Thriller', 'Horror'], 'A seaside town\'s police chief hunts the great white shark terrorising its beaches.'],
        ['Arrival', 2016, 116, 'Denis Villeneuve', ['Amy Adams', 'Jeremy Renner', 'Forest Whitaker'], ['Sci-Fi', 'Drama'], 'A linguist races to understand visitors from space before fear pushes the world to war.'],
        ['Dune: Part Two', 2024, 166, 'Denis Villeneuve', ['Timothée Chalamet', 'Zendaya', 'Rebecca Ferguson'], ['Sci-Fi', 'Action'], 'An exiled heir unites with the desert people of Arrakis against those who destroyed his family.'],
        ['Paddington 2', 2017, 104, 'Paul King', ['Ben Whishaw', 'Hugh Grant', 'Sally Hawkins'], ['Family', 'Comedy'], 'A marmalade-loving bear is framed for theft and must clear his name from prison.'],
        ['Casablanca', 1942, 102, 'Michael Curtiz', ['Humphrey Bogart', 'Ingrid Bergman', 'Paul Henreid'], ['Romance', 'Drama', 'War'], 'A cynical nightclub owner must choose between love and helping a resistance leader escape.'],
        ['The Silence of the Lambs', 1991, 118, 'Jonathan Demme', ['Jodie Foster', 'Anthony Hopkins'], ['Thriller', 'Crime', 'Horror'], 'An FBI trainee seeks the help of an imprisoned genius to catch a serial killer.'],
        ['Psycho', 1960, 109, 'Alfred Hitchcock', ['Anthony Perkins', 'Janet Leigh', 'Vera Miles'], ['Horror', 'Thriller'], 'A secretary on the run checks into a quiet motel run by a polite young man.'],
        ['Seven Samurai', 1954, 207, 'Akira Kurosawa', ['Toshiro Mifune', 'Takashi Shimura'], ['Action', 'Drama'], 'A poor farming village hires seven masterless samurai to defend it from bandits.'],
        ['Up', 2009, 96, 'Pete Docter', ['Ed Asner', 'Jordan Nagai'], ['Animation', 'Family', 'Comedy'], 'A widower ties thousands of balloons to his house and flies off with an unexpected stowaway.'],
        ['Hot Fuzz', 2007, 121, 'Edgar Wright', ['Simon Pegg', 'Nick Frost', 'Timothy Dalton'], ['Comedy', 'Action', 'Crime'], 'A top London police officer is reassigned to a sleepy village that is hiding something.'],
        ['Taxi Driver', 1976, 114, 'Martin Scorsese', ['Robert De Niro', 'Jodie Foster', 'Cybill Shepherd'], ['Crime', 'Drama'], 'An insomniac cab driver drifts through night-time New York towards violence.'],
        ['Goodfellas', 1990, 145, 'Martin Scorsese', ['Ray Liotta', 'Robert De Niro', 'Joe Pesci'], ['Crime', 'Drama'], 'Three decades in the life of a mob associate, from starstruck teenager to informant.'],
    ];

    public function load(ObjectManager $manager): void
    {
        $genres = [];
        foreach (self::GENRES as $name) {
            $genres[$name] = new Genre($name);
            $manager->persist($genres[$name]);
            $this->addReference('genre-'.$name, $genres[$name]);
        }

        /** @var array<string, Person> $people */
        $people = [];
        $person = static function (string $name) use (&$people, $manager): Person {
            if (!isset($people[$name])) {
                $people[$name] = new Person($name);
                $manager->persist($people[$name]);
            }

            return $people[$name];
        };

        $adders = ['user-alice', 'user-bob', 'user-chloe', 'user-dev', 'user-erin', 'user-moderator'];
        $created = new \DateTimeImmutable('-11 months');

        foreach (self::MOVIES as $i => [$title, $year, $minutes, $director, $cast, $genreNames, $synopsis]) {
            $movie = (new Movie())
                ->setTitle($title)
                ->setReleaseYear($year)
                ->setRunningTime($minutes)
                ->setSynopsis($synopsis)
                ->setDirector($person($director))
                ->setAddedBy($this->getReference($adders[$i % \count($adders)], User::class))
                ->setCreatedAt($created->modify(\sprintf('+%d days', $i * 9)))
                ->setPosterFilename($this->copyPoster($title));

            foreach ($cast as $actor) {
                $movie->addCastMember($person($actor));
            }
            foreach ($genreNames as $g) {
                $movie->addGenre($genres[$g]);
            }

            $manager->persist($movie);
            $this->addReference('movie-'.$i, $movie);
        }

        $manager->flush();
    }

    /** Copies the bundled poster for $title into uploads/posters; null when the film has none. */
    private function copyPoster(string $title): ?string
    {
        $name = $this->slugger->slug($title)->lower()->toString().'.jpg';
        $source = $this->posterSourceDir.'/'.$name;
        if (!is_file($source)) {
            return null;
        }

        $this->filesystem->copy($source, $this->uploadDir.'/'.ImageUploader::POSTERS.'/'.$name, true);

        return ImageUploader::POSTERS.'/'.$name;
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}
