<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Person;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Person>
 */
class PersonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Person::class);
    }

    /** Case-insensitive lookup so "christopher nolan" matches "Christopher Nolan". */
    public function findOneByNameInsensitive(string $name): ?Person
    {
        /** @var Person|null $person */
        $person = $this->createQueryBuilder('p')
            ->where('LOWER(p.name) = LOWER(:name)')
            ->setParameter('name', trim($name))
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        return $person;
    }

    /**
     * Names for the HTML <datalist> autocomplete on the movie form.
     *
     * @return list<string>
     */
    public function findAllNames(int $limit = 1000): array
    {
        /** @var list<string> $names */
        $names = $this->createQueryBuilder('p')
            ->select('p.name')
            ->orderBy('p.name', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getSingleColumnResult();

        return $names;
    }

    /**
     * Everyone who has directed at least one film, with film-level aggregates, in one grouped query.
     * filmAverage is the mean of the films' own (cached) audience averages, ignoring unreviewed films.
     *
     * @return list<array{person: Person, films: int, filmAverage: float|null, filmReviews: int}>
     */
    public function findDirectorsWithFilmStats(): array
    {
        /** @var list<array{0: Person, films: int|string, filmAverage: float|string|null, filmReviews: int|string|null}> $rows */
        $rows = $this->createQueryBuilder('p')
            ->select('p', 'COUNT(m.id) AS films', 'AVG(m.averageRating) AS filmAverage', 'SUM(m.reviewCount) AS filmReviews')
            ->innerJoin('p.directedMovies', 'm')
            ->groupBy('p.id')
            ->orderBy('p.name', 'ASC')
            ->getQuery()
            ->getResult();

        return array_map(static fn (array $row): array => [
            'person' => $row[0],
            'films' => (int) $row['films'],
            'filmAverage' => null === $row['filmAverage'] ? null : (float) $row['filmAverage'],
            'filmReviews' => (int) $row['filmReviews'],
        ], $rows);
    }

    /**
     * People whose name contains $q, directors first, with how many films each directed (0 = actor only).
     *
     * @return list<array{person: Person, films: int}>
     */
    public function findNameMatches(string $q, int $limit): array
    {
        /** @var list<array{0: Person, films: int|string}> $rows */
        $rows = $this->createQueryBuilder('p')
            ->select('p', 'COUNT(m.id) AS films')
            ->leftJoin('p.directedMovies', 'm')
            ->where('LOWER(p.name) LIKE :q')
            ->setParameter('q', '%'.addcslashes(mb_strtolower($q), '%_').'%')
            ->groupBy('p.id')
            ->orderBy('films', 'DESC')
            ->addOrderBy('p.name', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return array_map(static fn (array $row): array => ['person' => $row[0], 'films' => (int) $row['films']], $rows);
    }
}
