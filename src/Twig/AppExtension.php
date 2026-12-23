<?php

declare(strict_types=1);

namespace App\Twig;

use Symfony\Component\Asset\Packages;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * Small presentation helpers used across templates.
 */
final class AppExtension extends AbstractExtension
{
    public function __construct(private readonly Packages $assets)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('upload_url', $this->uploadUrl(...)),
            new TwigFunction('moderation_reported_count', [ModerationRuntime::class, 'reportedCount']),
        ];
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('initials', $this->initials(...)),
            new TwigFilter('hue', $this->hue(...)),
        ];
    }

    /** Public URL of a file stored by App\Service\ImageUploader, e.g. "posters/heat-ab12.jpg". */
    public function uploadUrl(?string $relativePath): ?string
    {
        return null === $relativePath || '' === $relativePath ? null : $this->assets->getUrl('uploads/'.$relativePath);
    }

    /** "Christopher Nolan" -> "CN", used for avatar and poster placeholders. */
    public function initials(?string $name, int $max = 2): string
    {
        $initials = '';
        foreach (preg_split('/[\s\-_.]+/u', trim((string) $name)) ?: [] as $word) {
            if ('' !== $word) {
                $initials .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }

        return mb_substr('' !== $initials ? $initials : '?', 0, $max);
    }

    /** Stable colour hue (0-359) derived from text, so each placeholder poster gets its own colour. */
    public function hue(?string $text): int
    {
        return (int) (hexdec(substr(md5((string) $text), 0, 6)) % 360);
    }
}
