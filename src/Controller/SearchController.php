<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Genre;
use App\Repository\GenreRepository;
use App\Repository\MovieRepository;
use App\Repository\PersonRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Asset\Packages;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Type-ahead data for the navbar search box (search_suggest_controller.js).
 *
 * Always returns the genre tags; with ?q= (2+ characters) also up to five matching films and five people.
 * Directors link to their director page, actors to a film search for their name. Read-only, so a plain GET.
 */
final class SearchController extends AbstractController
{
    private const LIMIT = 5;

    #[Route('/search/suggest', name: 'app_search_suggest', methods: ['GET'])]
    public function suggest(Request $request, GenreRepository $genres, MovieRepository $movies, PersonRepository $people, Packages $assets): JsonResponse
    {
        $q = mb_substr(trim($request->query->getString('q')), 0, 100);

        /** @var list<Genre> $genreList */
        $genreList = $genres->createOrderedQueryBuilder()->getQuery()->getResult();

        $data = [
            'genres' => array_map(static fn (Genre $g): array => ['slug' => (string) $g->getSlug(), 'name' => (string) $g->getName()], $genreList),
            'movies' => [],
            'people' => [],
        ];

        if (mb_strlen($q) >= 2) {
            foreach ($movies->findTitleMatches($q, self::LIMIT) as $movie) {
                $data['movies'][] = [
                    'label' => (string) $movie,
                    'url' => $this->generateUrl('app_movie_show', ['slug' => $movie->getSlug()]),
                    'thumb' => null !== $movie->getPosterFilename() ? $assets->getUrl('uploads/'.$movie->getPosterFilename()) : null,
                ];
            }
            foreach ($people->findNameMatches($q, self::LIMIT) as ['person' => $person, 'films' => $films]) {
                $data['people'][] = [
                    'label' => (string) $person->getName(),
                    'kind' => $films > 0 ? 'Director' : 'Actor',
                    'url' => $films > 0
                        ? $this->generateUrl('app_director_show', ['slug' => $person->getSlug()])
                        : $this->generateUrl('app_movie_index', ['q' => $person->getName()]),
                ];
            }
        }

        $response = new JsonResponse($data);
        $response->setPublic()->setMaxAge('' === $q ? 300 : 60);

        return $response;
    }
}
