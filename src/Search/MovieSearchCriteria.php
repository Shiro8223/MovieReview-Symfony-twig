<?php

declare(strict_types=1);

namespace App\Search;

use App\Entity\Genre;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The state of the faceted search form (bound by App\Form\MovieSearchType from the query string,
 * e.g. /movies?q=heat&genres[]=crime&decade=1990&rating=4&rtmin=90&rtmax=150&sort=top).
 *
 * A plain DTO: the search form never touches entities directly.
 */
final class MovieSearchCriteria
{
    public const SORT_TOP = 'top';
    public const SORT_NEWEST = 'newest';
    public const SORT_RELEASE = 'release';
    public const SORT_TITLE = 'title';
    public const SORT_MOST_REVIEWED = 'reviews';

    public const SORTS = [
        'Top rated' => self::SORT_TOP,
        'Most reviewed' => self::SORT_MOST_REVIEWED,
        'Recently added' => self::SORT_NEWEST,
        'Release year' => self::SORT_RELEASE,
        'Title A-Z' => self::SORT_TITLE,
    ];

    /** "N stars & up": the rating facet is five clickable stars. */
    public const MIN_RATINGS = [1, 2, 3, 4, 5];

    /**
     * Running-time slider: two handles moving in 30-minute steps from 0 to 4 hours.
     * Both handles at 0 means "no running-time filter"; the top stop means "and longer" (no upper bound).
     */
    public const RUNTIME_STEP = 30;
    public const RUNTIME_SLIDER_MAX = 240;

    #[Assert\Length(max: 100)]
    public ?string $q = null;

    /** @var Collection<int, Genre> */
    public Collection $genres;

    #[Assert\Range(min: 1880, max: 2100)]
    public ?int $decade = null;

    #[Assert\Choice(choices: self::MIN_RATINGS)]
    public ?int $rating = null;

    #[Assert\Range(min: 0, max: self::RUNTIME_SLIDER_MAX)]
    #[Assert\DivisibleBy(self::RUNTIME_STEP)]
    public ?int $runtimeMin = null;

    #[Assert\Range(min: 0, max: self::RUNTIME_SLIDER_MAX)]
    #[Assert\DivisibleBy(self::RUNTIME_STEP)]
    public ?int $runtimeMax = null;

    #[Assert\Choice(choices: self::SORTS)]
    public string $sort = self::SORT_TOP;

    public function __construct()
    {
        $this->genres = new ArrayCollection();
    }

    /**
     * The running-time filter as [min minutes, max minutes or null for "no upper bound"], or null when the
     * slider is untouched (both handles at 0, or the full 0-to-top range). Swapped handles are tolerated.
     *
     * @return array{int, int|null}|null
     */
    public function runtimeBounds(): ?array
    {
        $min = $this->runtimeMin ?? 0;
        $max = $this->runtimeMax ?? 0;
        if ($max > 0 && $max < $min) {
            [$min, $max] = [$max, $min];
        }
        if (0 === $max) {
            // Right handle never moved: either no filter, or "at least $min" when only the left one was.
            return $min > 0 ? [$min, null] : null;
        }
        if (0 === $min && self::RUNTIME_SLIDER_MAX === $max) {
            return null;
        }

        return [$min, self::RUNTIME_SLIDER_MAX === $max ? null : $max];
    }

    /** Human label for the active running-time range, e.g. "1h 30m to 2h 30m" or "2h and longer". */
    public function runtimeLabel(): ?string
    {
        $bounds = $this->runtimeBounds();
        if (null === $bounds) {
            return null;
        }
        [$min, $max] = $bounds;

        return null === $max ? self::minutesLabel($min).' and longer' : self::minutesLabel($min).' to '.self::minutesLabel($max);
    }

    /** 0 => "0m", 90 => "1h 30m", 120 => "2h". */
    public static function minutesLabel(int $minutes): string
    {
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;

        return match (true) {
            0 === $h => $m.'m',
            0 === $m => $h.'h',
            default => \sprintf('%dh %02dm', $h, $m),
        };
    }

    public function hasFilters(): bool
    {
        return (null !== $this->q && '' !== trim($this->q))
            || !$this->genres->isEmpty()
            || null !== $this->decade
            || null !== $this->rating
            || null !== $this->runtimeBounds();
    }
}
