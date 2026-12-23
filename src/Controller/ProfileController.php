<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Form\ProfileType;
use App\Repository\DirectorReviewRepository;
use App\Repository\ReviewRepository;
use App\Repository\WatchedFilmRepository;
use App\Service\AccountDeleter;
use App\Service\ImageUploader;
use App\Service\ProfileTimeline;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ProfileController extends AbstractController
{
    public function __construct(
        private readonly ReviewRepository $reviews,
        private readonly WatchedFilmRepository $watched,
        private readonly DirectorReviewRepository $directorReviews,
        private readonly PaginatorInterface $paginator,
        private readonly ProfileTimeline $timeline,
    ) {
    }

    /** The member's own dashboard: everything they watched and reviewed, incl. reviews a moderator has hidden. */
    #[Route('/profile', name: 'app_profile', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function profile(#[CurrentUser] User $user, Request $request): Response
    {
        return $this->renderProfile($user, $request, true, true);
    }

    /**
     * Shared by the private dashboard and the public member page.
     *
     * The main section is a grid of film tiles, each showing the member's verdict (stars + headline) beside the
     * poster rather than a wall of full review texts. Visitors see every watched film only when the member has
     * made the list public; otherwise they see just the films the member reviewed (reviews are always public).
     * $includeHidden shows the member's own hidden reviews (with the moderator's note) on their dashboard.
     */
    private function renderProfile(User $member, Request $request, bool $includeHidden, bool $ownProfile): Response
    {
        $showAllWatched = $ownProfile || $member->isWatchedPublic();
        $filter = $request->query->getString('show', ProfileTimeline::NEWEST);
        if (!\in_array($filter, ProfileTimeline::FILTERS, true)) {
            $filter = ProfileTimeline::NEWEST;
        }
        $hidden = $includeHidden ? [] : ['hidden' => false];

        return $this->render('profile/show.html.twig', [
            'member' => $member,
            'entries' => $this->paginator->paginate($this->timeline->entries($member, $filter, $includeHidden, $showAllWatched), $request->query->getInt('page', 1), 20),
            'filter' => $filter,
            'show_all_watched' => $showAllWatched,
            'watched_count' => $this->watched->countForUser($member),
            'review_count' => $this->reviews->count(['author' => $member] + $hidden),
            'director_review_count' => $this->directorReviews->count(['author' => $member] + $hidden),
            'own_profile' => $ownProfile,
        ]);
    }

    /**
     * Permanently deletes the member's own account. The member must type "delete" to confirm (the form says
     * this cannot be undone); then they are logged out.
     */
    #[Route('/profile/delete', name: 'app_profile_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, #[CurrentUser] User $user, AccountDeleter $deleter, TokenStorageInterface $tokens): Response
    {
        $payload = $request->getPayload();
        if (!$this->isCsrfTokenValid('delete-account', $payload->getString('_token'))) {
            $this->addFlash('danger', 'Your session expired. Please try again.');

            return $this->redirectToRoute('app_profile_edit', [], Response::HTTP_SEE_OTHER);
        }
        if ('delete' !== mb_strtolower(trim($payload->getString('confirm')))) {
            $this->addFlash('danger', 'Your account was not deleted: type the word delete to confirm.');

            return $this->redirect($this->generateUrl('app_profile_edit').'#delete-account', Response::HTTP_SEE_OTHER);
        }
        if (null !== $refusal = $deleter->refusal($user)) {
            $this->addFlash('danger', $refusal);

            return $this->redirect($this->generateUrl('app_profile_edit').'#delete-account', Response::HTTP_SEE_OTHER);
        }

        $deleter->delete($user);

        // Log out by hand (token, session, remember-me cookie) so the confirmation survives into the new session.
        $tokens->setToken(null);
        $request->getSession()->invalidate();
        $this->addFlash('success', 'Your account, reviews and all related data have been permanently deleted.');
        $response = $this->redirectToRoute('app_home', [], Response::HTTP_SEE_OTHER);
        $response->headers->clearCookie('REMEMBERME');

        return $response;
    }

    #[Route('/profile/edit', name: 'app_profile_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(
        #[CurrentUser] User $user,
        Request $request,
        EntityManagerInterface $entityManager,
        ImageUploader $imageUploader,
    ): Response {
        $form = $this->createForm(ProfileType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('avatarFile')->getData();
            $saved = true;

            if ($file instanceof UploadedFile) {
                try {
                    $user->setAvatarFilename($imageUploader->replace($user->getAvatarFilename(), $file, ImageUploader::AVATARS));
                } catch (FileException) {
                    $form->get('avatarFile')->addError(new FormError('The image could not be saved. Please try again.'));
                    $saved = false;
                }
            } elseif (true === $form->get('removeAvatar')->getData()) {
                $imageUploader->remove($user->getAvatarFilename());
                $user->setAvatarFilename(null);
            }

            if ($saved) {
                $entityManager->flush();
                $this->addFlash('success', 'Your profile has been updated.');

                return $this->redirectToRoute('app_profile', [], Response::HTTP_SEE_OTHER);
            }
        } elseif ($form->isSubmitted()) {
            // Invalid submission: undo in-memory changes so the navbar keeps showing the persisted display name.
            $entityManager->refresh($user);
        }

        return $this->render('profile/edit.html.twig', ['form' => $form]);
    }

    /** Public member page: only their visible reviews. */
    #[Route('/members/{id:member}', name: 'app_member_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function member(User $member, Request $request): Response
    {
        return $this->renderProfile($member, $request, false, $this->getUser() === $member);
    }
}
