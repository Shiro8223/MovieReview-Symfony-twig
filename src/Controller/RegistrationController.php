<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager,
        Security $security,
    ): Response {
        if (null !== $this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();

            // Hash with the algorithm configured in security.yaml ("auto" = bcrypt/argon2, upgraded over time).
            $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));
            $user->acceptTerms(User::TERMS_VERSION); // the agreeTerms checkbox is required (IsTrue)

            $entityManager->persist($user);
            $entityManager->flush();

            // Log the new member straight in through the main firewall's form_login authenticator.
            $security->login($user, 'form_login', 'main');
            $this->addFlash('success', \sprintf('Welcome to CineCritique, %s!', $user->getDisplayName()));

            return $this->redirectToRoute('app_home', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('registration/register.html.twig', ['form' => $form]);
    }
}
