<?php

declare(strict_types=1);

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

(new Dotenv())->bootEnv(dirname(__DIR__).'/.env');

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}

/*
 * Build a fresh SQLite test database (var/data_test.db) and load the deterministic fixtures ONCE per
 * run. dama/doctrine-test-bundle then rolls back whatever each individual test changes, so every
 * test starts from exactly this state. Set SKIP_DB_RESET=1 to reuse the existing database.
 */
if (!getenv('SKIP_DB_RESET')) {
    $console = escapeshellarg(\PHP_BINARY).' '.escapeshellarg(dirname(__DIR__).'/bin/console');
    foreach ([
        // Drop the whole (SQLite) database file: with foreign keys enforced, dropping tables one by one can fail.
        // SQLite recreates the file on the next connection.
        'doctrine:database:drop --force --env=test -q',
        'doctrine:schema:create --env=test -q',
        'doctrine:fixtures:load --env=test -n -q --group=core', // the small, hand-checked data set (not the showcase)
    ] as $command) {
        passthru($console.' '.$command, $exitCode);
        if (0 !== $exitCode) {
            throw new RuntimeException('Test database setup failed: '.$command);
        }
    }
}
