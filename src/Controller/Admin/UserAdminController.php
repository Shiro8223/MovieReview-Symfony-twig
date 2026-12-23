<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\Admin\UserAdminType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/users')]
#[IsGranted(User::ROLE_ADMIN)]
final class UserAdminController extends AbstractController
{
    #[Route('', name: 'app_admin_users', methods: ['GET'])]
    public function index(Request $request, UserRepository $users, PaginatorInterface $paginator): Response
    {
        $search = $request->query->getString('q');

        return $this->render('admin/users/index.html.twig', [
            'users' => $paginator->paginate($users->createAdminListQueryBuilder($search), $request->query->getInt('page', 1), 20),
            'search' => $search,
        ]);
    }

    #[Route('/{id:member}/edit', name: 'app_admin_user_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, User $member, #[CurrentUser] User $admin, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UserAdminType::class, $member, ['current_role' => $member->getPrimaryRole()]);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            /** @var string $role */
            $role = $form->get('role')->getData();

            // Guard rail: an administrator must not lock themselves out of the admin area.
            if ($member->getId() === $admin->getId() && (User::ROLE_ADMIN !== $role || $member->isBanned())) {
                $form->addError(new FormError('You cannot remove your own administrator role or suspend yourself.'));
            }

            if ($form->isValid()) {
                // Store only the highest role; the role_hierarchy grants the ones below it.
                $member->setRoles(User::ROLE_USER === $role ? [] : [$role]);
                $entityManager->flush();
                $this->addFlash('success', \sprintf('%s updated.', $member->getDisplayName()));

                return $this->redirectToRoute('app_admin_users', [], Response::HTTP_SEE_OTHER);
            }

            $entityManager->refresh($member);
        }

        return $this->render('admin/users/edit.html.twig', ['member' => $member, 'form' => $form]);
    }
}
