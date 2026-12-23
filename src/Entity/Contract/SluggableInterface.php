<?php

declare(strict_types=1);

namespace App\Entity\Contract;

/**
 * Entities that expose a human-readable URL slug.
 *
 * The slug is generated once, on first persist, by App\Doctrine\SlugListener, so URLs stay stable
 * even if the source text (e.g. a movie title) is later corrected.
 */
interface SluggableInterface
{
    /** Text the slug is derived from, e.g. "Heat 1995". */
    public function getSlugSource(): string;

    public function getSlug(): ?string;

    public function setSlug(string $slug): static;
}
