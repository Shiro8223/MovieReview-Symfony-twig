<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Movie;
use App\Entity\User;
use App\Service\WatchedManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * The member's "watched" list: toggling a film (plain POST or fetch() with JSON, see watched_controller.js)
 * and choosing whether the list is public.
 */
#[IsGranted('ROLE_USER')]
final class WatchedController extends AbstractController
{
    #[Route('/movies/{slug:movie}/watched', name: 'app_movie_watched', methods: ['POST'])]
    public function toggle(Request $request, Movie $movie, #[CurrentUser] User $user, WatchedManager $manager): Response
    {
        $wantsJson = 'json' === $request->getPreferredFormat();

        if (!$this->isCsrfTokenValid('watched-'.$movie->getId(), $request->getPayload()->getString('_token'))) {
            if ($wantsJson) {
                return $this->json(['error' => 'Invalid CSRF token.'], Response::HTTP_FORBIDDEN);
            }
            $this->addFlash('danger', 'Your session expired. Please try again.');

            return $this->redirectToRoute('app_movie_show', ['slug' => $movie->getSlug()], Response::HTTP_SEE_OTHER);
        }

        $watched = $manager->toggle($user, $movie);

        if ($wantsJson) {
            return new JsonResponse(['watched' => $watched]);
        }
        $this->addFlash('success', $watched ? \sprintf('"%s" added to your watched films.', $movie->getTitle()) : \sprintf('"%s" removed from your watched films.', $movie->getTitle()));

        return $this->redirectToRoute('app_movie_show', ['slug' => $movie->getSlug()], Response::HTTP_SEE_OTHER);
    }

    #[Route('/profile/watched-visibility', name: 'app_profile_watched_visibility', methods: ['POST'])]
    public function visibility(Request $request, #[CurrentUser] User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('watched-visibility', $request->getPayload()->getString('_token'))) {
            $user->setWatchedPublic('1' === $request->getPayload()->getString('public'));
            $entityManager->flush();
            $this->addFlash('success', $user->isWatchedPublic()
                ? 'Your watched films now show on your public profile.'
                : 'Your watched films are now private. Your reviews stay public.');
        } else {
            $this->addFlash('danger', 'Your session expired. Please try again.');
        }

        return $this->redirect($this->generateUrl('app_profile').'#watched', Response::HTTP_SEE_OTHER);
    }
}
