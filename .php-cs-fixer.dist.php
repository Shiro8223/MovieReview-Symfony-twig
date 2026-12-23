<?php

// Coding standard: the official Symfony ruleset (PSR-12 + Symfony conventions).
// Check: php vendor/bin/php-cs-fixer check --diff   Fix: php vendor/bin/php-cs-fixer fix
$finder = (new PhpCsFixer\Finder())
    ->in([__DIR__.'/src', __DIR__.'/tests', __DIR__.'/packages/rating-bundle'])
    ->exclude(['var', 'vendor']);

return (new PhpCsFixer\Config())
    ->setRules([
        '@Symfony' => true,
        '@Symfony:risky' => true,
        'declare_strict_types' => true,
        // Symfony core style: global classes are written \DateTimeImmutable, never imported.
        'global_namespace_import' => ['import_classes' => false, 'import_constants' => false, 'import_functions' => false],
    ])
    ->setRiskyAllowed(true)
    ->setFinder($finder)
    ->setCacheFile(__DIR__.'/var/.php-cs-fixer.cache');
