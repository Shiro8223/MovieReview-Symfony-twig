<?php

declare(strict_types=1);

namespace App\Tests\Search;

use App\Entity\Genre;
use App\Entity\Movie;
use App\Search\MovieSearch;
use App\Search\MovieSearchCriteria;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Advanced requirement: faceted search. Runs against the deterministic fixture catalogue.
 */
final class MovieSearchTest extends KernelTestCase
{
    private MovieSearch $search;
    private EntityManagerInterface $em;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->search = static::getContainer()->get(MovieSearch::class);
        $this->em = static::getContainer()->get(EntityManagerInterface::class);
    }

    public function testFiltersCombineWithAnd(): void
    {
        $results = $this->search(genres: ['Crime'], runtime: [150, 240]); // crime AND 2h30 or longer (240 = top stop, no upper bound)
        $titles = array_map(static fn (Movie $m): ?string => $m->getTitle(), iterator_to_array($results->getItems(), false));
        sort($titles);

        // Crime films of 150+ minutes in CatalogueFixtures: Godfather 175, Heat 170, Pulp Fiction 154, Dark Knight 152.
        self::assertSame(['Heat', 'Pulp Fiction', 'The Dark Knight', 'The Godfather'], $titles);
        foreach ($results as $movie) {
            self::assertGreaterThanOrEqual(150, $movie->getRunningTime());
            self::assertContains('Crime', $movie->getGenres()->map(static fn (Genre $g) => $g->getName())->toArray());
        }
    }

    public function testFacetCountsIgnoreTheirOwnSelectionButRespectOthers(): void
    {
        $criteria = $this->criteria(genres: ['Crime']);
        $facets = $this->search->facets($criteria);
        $drama = array_values(array_filter($facets['genres'], static fn (array $g): bool => 'drama' === $g['slug']))[0];

        // Genres drill down: with Crime selected, Drama counts the films that are Crime AND Drama...
        self::assertSame($this->search(genres: ['Crime', 'Drama'])->getTotalItemCount(), $drama['count']);
        // ...and genres that never occur with Crime are not offered at all.
        self::assertSame([], array_values(array_filter($facets['genres'], static fn (array $g): bool => 'musical' === $g['slug'])));

        // ...but the runtime facet only counts crime films.
        $longBands = array_sum(array_filter($facets['runtimes'], static fn (int $start): bool => $start >= 150, \ARRAY_FILTER_USE_KEY));
        self::assertSame($this->search(genres: ['Crime'], runtime: [150, 240])->getTotalItemCount(), $longBands);
        self::assertSame(range(0, 210, 30), array_keys($facets['runtimes']), 'One histogram band per 30 minutes');
    }

    /**
     * @param list<string>         $genres
     * @param array{int, int}|null $runtime slider positions [left, right] in minutes
     *
     * @return \Knp\Component\Pager\Pagination\PaginationInterface<int, Movie>
     */
    private function search(?string $q = null, array $genres = [], ?array $runtime = null, ?int $rating = null, int $perPage = 50): \Knp\Component\Pager\Pagination\PaginationInterface
    {
        return $this->search->search($this->criteria($q, $genres, $runtime, $rating), 1, $perPage);
    }

    /**
     * @param list<string>         $genres
     * @param array{int, int}|null $runtime
     */
    private function criteria(?string $q = null, array $genres = [], ?array $runtime = null, ?int $rating = null): MovieSearchCriteria
    {
        $c = new MovieSearchCriteria();
        $c->q = $q;
        [$c->runtimeMin, $c->runtimeMax] = $runtime ?? [null, null];
        $c->rating = $rating;
        foreach ($genres as $name) {
            $genre = $this->em->getRepository(Genre::class)->findOneBy(['name' => $name]);
            self::assertNotNull($genre);
            $c->genres->add($genre);
        }

        return $c;
    }
}
