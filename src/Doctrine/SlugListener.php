<?php

declare(strict_types=1);

namespace App\Doctrine;

use App\Entity\Contract\SluggableInterface;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * Generates URL slugs for every SluggableInterface entity on first persist.
 *
 * One generic listener instead of slug code copied into each entity: entities stay plain PHP
 * objects (no service dependencies), and the slug rules live in one place.
 */
#[AsDoctrineListener(event: Events::prePersist)]
final class SlugListener
{
    public function __construct(private readonly SluggerInterface $slugger)
    {
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof SluggableInterface || null !== $entity->getSlug()) {
            return;
        }

        $slug = $this->slugger->slug($entity->getSlugSource())->lower()->toString();
        $entity->setSlug('' !== $slug ? $slug : bin2hex(random_bytes(4)));
    }
}
