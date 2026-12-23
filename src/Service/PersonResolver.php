<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Person;
use App\Repository\PersonRepository;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Turns names typed by users into Person entities: reuses an existing person (case-insensitive),
 * otherwise creates a new, not-yet-persisted one (Movie cascades the persist).
 *
 * This is what makes "add a movie that doesn't exist yet" work without first having to create its
 * director and actors on separate pages.
 */
final class PersonResolver implements ResetInterface
{
    /** @var array<string, Person> new people created during this request, keyed by lower-case name */
    private array $created = [];

    public function __construct(private readonly PersonRepository $people)
    {
    }

    public function resolve(string $name): ?Person
    {
        $name = (string) preg_replace('/\s+/u', ' ', trim($name));
        if ('' === $name) {
            return null;
        }
        $key = mb_strtolower($name);

        // Same name twice in one form (e.g. director who also acts) must map to ONE new entity.
        return $this->created[$key]
            ??= $this->people->findOneByNameInsensitive($name) ?? new Person($name);
    }

    /**
     * Splits "Al Pacino, Robert De Niro; Val Kilmer" (commas, semicolons or new lines) into people,
     * dropping blanks and duplicates while preserving order.
     *
     * @return list<Person>
     */
    public function resolveList(string $names): array
    {
        $people = [];
        foreach (preg_split('/[,;\n]+/u', $names) ?: [] as $name) {
            $person = $this->resolve($name);
            if (null !== $person && !\in_array($person, $people, true)) {
                $people[] = $person;
            }
        }

        return $people;
    }

    public function reset(): void
    {
        $this->created = [];
    }
}
