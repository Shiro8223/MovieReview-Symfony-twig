<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\MovieRepository;
use App\Repository\PersonRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * Crawler support: robots.txt and an XML sitemap (sitemaps.org protocol 0.9).
 *
 * robots.txt is a route rather than a static file because the Sitemap line must be an absolute URL,
 * which depends on the host the site is served from.
 */
final class SeoController extends AbstractController
{
    #[Route('/robots.txt', name: 'app_robots', methods: ['GET'], format: 'txt')]
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            // Private, per-user or write-only areas; nothing there is useful in search results.
            'Disallow: /admin/',
            'Disallow: /moderation',
            'Disallow: /profile',
            'Disallow: /movies/new',
            'Disallow: /director-reviews/',
            'Disallow: /search/suggest',
            '',
            'Sitemap: '.$this->generateUrl('app_sitemap', [], UrlGeneratorInterface::ABSOLUTE_URL),
        ];

        return new Response(implode("\n", $lines)."\n", Response::HTTP_OK, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    #[Route('/sitemap.xml', name: 'app_sitemap', methods: ['GET'], format: 'xml')]
    public function sitemap(MovieRepository $movies, PersonRepository $people): Response
    {
        $response = $this->render('seo/sitemap.xml.twig', [
            'movies' => $movies->findBy([], ['title' => 'ASC']),
            'directors' => array_column($people->findDirectorsWithFilmStats(), 'person'),
        ]);
        $response->headers->set('Content-Type', 'application/xml; charset=UTF-8');

        return $response;
    }
}
