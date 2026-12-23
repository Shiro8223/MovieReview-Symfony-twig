<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\User;
use App\Tests\AppWebTestCase;

/**
 * Advanced requirement: multiple role levels (user / moderator / administrator).
 */
final class AdminTest extends AppWebTestCase
{
    public function testModeratorsCannotReachTheAdminArea(): void
    {
        $this->loginAs('mod@cinecritique.test');
        $this->client->request('GET', '/admin/users');

        self::assertResponseStatusCodeSame(403);
    }
}
