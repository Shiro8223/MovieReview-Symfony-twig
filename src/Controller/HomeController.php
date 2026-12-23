<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Repository\MovieRepository;
use App\Repository\ReviewRepository;
use App\Service\DirectorStatistics;
use App\Service\RatingStatistics;
use App\Service\ReviewCardContext;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(
        MovieRepository $movies,
        ReviewRepository $reviews,
        ReviewCardContext $reactions,
        RatingStatistics $ratingStatistics,
        DirectorStatistics $directorStatistics,
    ): Response {
        $topRated = $movies->findTopRated(6, $ratingStatistics->confidenceThreshold(), $ratingStatistics->priorMean());
        $recent = $movies->findRecentlyAdded(6);
        $movies->preloadGenres([...$topRated, ...$recent]);
        $latest = $reviews->findLatestVisible(3);
        $user = $this->getUser();

        return $this->render('home/index.html.twig', [
            'top_rated' => $topRated,
            'recent_movies' => $recent,
            'latest_reviews' => $latest,
            'reactions' => $reactions->summaryFor($latest, $user instanceof User ? $user : null),
            'top_directors' => \array_slice($directorStatistics->directory(DirectorStatistics::SORT_TOP), 0, 6),
            'movie_count' => $movies->countAll(),
            'review_count' => $reviews->countVisible(),
        ]);
    }
}
