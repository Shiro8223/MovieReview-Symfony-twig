<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stores the visitor's cookie choice from the banner (no-JavaScript path; cookie_consent_controller.js
 * sets the same cookie client-side).
 *
 *  all        essential cookies + remembering the site colour on this device (local storage)
 *  essential  essential cookies only (session, CSRF, optional remember-me); site colour lasts one visit
 *  reset      forget the choice, so the banner shows again (withdrawing consent is as easy as giving it)
 *
 * No CSRF token: the worst a forged request can do is change a visitor's own cookie preference.
 */
final class CookieConsentController extends AbstractController
{
    public const COOKIE = 'cc_consent';
    public const CHOICES = ['all', 'essential'];
    private const LIFETIME = '+180 days';

    #[Route('/cookies/consent', name: 'app_cookie_consent', methods: ['POST'])]
    public function consent(Request $request): Response
    {
        $payload = $request->getPayload();
        $choice = $payload->getString('choice');
        $redirect = $payload->getString('redirect');

        // Only follow local paths (open-redirect protection).
        $target = str_starts_with($redirect, '/') && !str_starts_with($redirect, '//') ? $redirect : $this->generateUrl('app_home');
        $response = new RedirectResponse($target, Response::HTTP_SEE_OTHER);

        if ('reset' === $choice) {
            $response->headers->clearCookie(self::COOKIE, '/');
        } elseif (\in_array($choice, self::CHOICES, true)) {
            $response->headers->setCookie(
                Cookie::create(self::COOKIE, $choice, new \DateTimeImmutable(self::LIFETIME), '/', null, $request->isSecure(), false, false, Cookie::SAMESITE_LAX),
            );
        }

        return $response;
    }
}
