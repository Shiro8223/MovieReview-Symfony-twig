<?php

declare(strict_types=1);

namespace App\Enum;

/** Why a member reported a review (shown to moderators in the queue). */
enum ReportReason: string
{
    case Spam = 'spam';
    case Abusive = 'abusive';
    case Spoilers = 'spoilers';
    case OffTopic = 'off_topic';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Spam => 'Spam or advertising',
            self::Abusive => 'Abusive or hateful',
            self::Spoilers => 'Unmarked spoilers',
            self::OffTopic => 'Not about the film',
            self::Other => 'Something else',
        };
    }
}
