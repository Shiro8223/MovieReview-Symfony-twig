<?php

declare(strict_types=1);

namespace App\Form\DataTransformer;

use App\Entity\Person;
use App\Service\PersonResolver;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/**
 * Person entity  <->  "Christopher Nolan" text field.
 *
 * @implements DataTransformerInterface<Person, string>
 */
final class PersonToNameTransformer implements DataTransformerInterface
{
    public function __construct(private readonly PersonResolver $resolver)
    {
    }

    public function transform(mixed $value): string
    {
        return null === $value ? '' : (string) $value->getName();
    }

    public function reverseTransform(mixed $value): ?Person
    {
        if (null === $value || '' === trim((string) $value)) {
            return null; // the entity's NotNull constraint produces the user-facing message
        }
        if (mb_strlen((string) $value) > 120) {
            throw new TransformationFailedException('Name too long.', 0, null, 'Names can be at most 120 characters.');
        }

        return $this->resolver->resolve((string) $value);
    }
}
