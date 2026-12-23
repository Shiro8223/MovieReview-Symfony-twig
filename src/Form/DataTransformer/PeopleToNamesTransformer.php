<?php

declare(strict_types=1);

namespace App\Form\DataTransformer;

use App\Entity\Person;
use App\Service\PersonResolver;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/**
 * Collection of Person  <->  "Al Pacino, Robert De Niro, Val Kilmer".
 *
 * A comma-separated field is far quicker for users than adding actors one by one, and the
 * resolver reuses existing people so the same actor is never duplicated.
 *
 * @implements DataTransformerInterface<iterable<Person>, string>
 */
final class PeopleToNamesTransformer implements DataTransformerInterface
{
    public function __construct(private readonly PersonResolver $resolver)
    {
    }

    public function transform(mixed $value): string
    {
        if (null === $value) {
            return '';
        }

        $names = [];
        foreach ($value as $person) {
            $names[] = (string) $person->getName();
        }

        return implode(', ', array_filter($names));
    }

    /**
     * @return list<Person>
     */
    public function reverseTransform(mixed $value): array
    {
        if (null === $value || '' === trim((string) $value)) {
            return [];
        }

        foreach (preg_split('/[,;\n]+/u', (string) $value) ?: [] as $name) {
            if (mb_strlen(trim($name)) > 120) {
                throw new TransformationFailedException('Name too long.', 0, null, 'Each name can be at most 120 characters.');
            }
        }

        return $this->resolver->resolveList((string) $value);
    }
}
