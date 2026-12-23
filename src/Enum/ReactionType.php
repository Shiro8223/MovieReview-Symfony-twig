<?php

declare(strict_types=1);

namespace App\Enum;

/**
 * The reactions a member can leave on someone else's review.
 *
 * A PHP backed enum is the single source of truth: Doctrine stores the string value (enumType mapping),
 * the controller validates incoming values with tryFrom(), and Twig loops over cases() to draw the bar.
 * The product rule is "at most five reaction types" (a longer row of buttons stops being scannable);
 * ReactionTypeTest enforces it, so adding a sixth case fails the build.
 */
enum ReactionType: string
{
    case Like = 'like';
    case Love = 'love';
    case Funny = 'funny';
    case Wow = 'wow';
    case Sad = 'sad';

    public const MAX_TYPES = 5;

    public function emoji(): string
    {
        return match ($this) {
            self::Like => '👍',
            self::Love => '❤️',
            self::Funny => '😂',
            self::Wow => '😮',
            self::Sad => '😢',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Like => 'Like',
            self::Love => 'Love',
            self::Funny => 'Funny',
            self::Wow => 'Wow',
            self::Sad => 'Sad',
        };
    }

    /**
     * Zero count for every type, in display order (the shape the templates and the JSON endpoint use).
     *
     * @return array<string, int>
     */
    public static function emptyCounts(): array
    {
        return array_fill_keys(array_map(static fn (self $t): string => $t->value, self::cases()), 0);
    }
}
