<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Terms and conditions + privacy notice (a coursework placeholder written to the shape UK GDPR expects).
 *
 * ?from=register shows a prominent "back to sign up" link, so a visitor who opens the terms from the
 * registration form can always return to it (the registration form also opens this page in a new tab,
 * so what they have typed is not lost).
 */
final class LegalController extends AbstractController
{
    #[Route('/terms', name: 'app_terms', methods: ['GET'])]
    public function terms(Request $request): Response
    {
        return $this->render('legal/terms.html.twig', [
            'version' => User::TERMS_VERSION,
            'from_register' => 'register' === $request->query->getString('from'),
        ]);
    }
}
