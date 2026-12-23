<?php

declare(strict_types=1);

namespace App\DataFixtures\Showcase;

/**
 * Original, templated review texts for the showcase data set. Placeholders: {title}, {director}, {actor},
 * {year}, {genre}. Several variants per star level keep the feed from repeating itself.
 */
final class ReviewTextBank
{
    /** @var array<int, list<array{string, string}>> stars => [headline, body] */
    public const MOVIE = [
        5 => [
            ['A hidden gem', 'I went into {title} knowing nothing and came out wanting to tell everyone. {director} does so much with so little, and {actor} is quietly brilliant.'],
            ['Why is nobody talking about this?', '{title} deserves a far bigger audience. The {genre} elements are handled with real care and {actor} gives a performance that sticks with you.'],
            ['Instant favourite', 'From the first scene {title} had me. It feels completely of its time ({year}) yet never dated. {director} clearly knew exactly what they wanted.'],
            ['Stunning', 'Every frame of {title} is thought through. I rewatched the ending twice. {actor} carries the emotional weight effortlessly.'],
            ['Seek this one out', 'A friend recommended {title} for years and I finally watched it. They were right. Funny, sad and sharp all at once.'],
        ],
        4 => [
            ['Really good, slightly uneven', '{title} has a terrific middle hour and a couple of slow patches. {actor} is the reason to watch, and {director} has a great eye.'],
            ['Better than its reputation', 'I expected a forgettable {genre} film and got something smart instead. Not perfect, but {title} is well worth your time.'],
            ['Confident and well made', 'You can tell {director} trusted the material. The pacing is patient and the payoff mostly lands. {actor} is excellent.'],
            ['A solid recommendation', '{title} does what it sets out to do and does it well. A couple of scenes run long, but the performances keep it alive.'],
            ['Surprisingly moving', 'I did not expect {title} to get to me, but the last act did. {actor} has one scene in particular that is brilliant.'],
        ],
        3 => [
            ['Decent, not essential', '{title} has good ideas and a few memorable moments, but it never quite comes together. Worth it for {actor}.'],
            ['Watchable', 'A perfectly fine {genre} film for a quiet evening. {director} keeps things moving, even if the story is predictable.'],
            ['Mixed bag', 'The first half of {title} is gripping, the second half loses its nerve. I liked it more than I can recommend it.'],
            ['Good performances, thin script', '{actor} is better than the material here. {title} looks great but the plot runs out of steam.'],
        ],
        2 => [
            ['Not for me', 'I wanted to like {title} but it felt slow and oddly flat. A couple of nice shots do not make up for the script.'],
            ['Dated in the wrong ways', 'Some films from {year} hold up; {title} mostly does not. {actor} tries hard, though.'],
            ['Style without much else', '{director} has a look in mind, but {title} kept me at arm\'s length the whole way through.'],
        ],
        1 => [
            ['Gave up halfway', 'I really tried with {title}. The tone is all over the place and I never believed a single character.'],
            ['Overhyped', 'Someone told me {title} was a cult classic. I am still waiting to find out why.'],
        ],
    ];

    /** @var list<string> bios for generated members (null-ish members get none) */
    public const BIOS = [
        'Watches one film a night, reviews the ones worth arguing about.',
        'World cinema, late-night horror and anything with a good score.',
        'Film student. Strong opinions about aspect ratios.',
        'Mostly here for 80s action and Korean thrillers.',
        'Retired projectionist. Miss the sound of reels.',
        'Animation nerd and occasional festival volunteer.',
        'Comedy first, everything else second.',
        'Trying to watch every film from the year I was born.',
        'Romance and costume drama apologist.',
        'Cult classics, B-movies and the odd masterpiece.',
        'Slow cinema fan. Yes, really.',
        'Weekend reviewer, weekday spreadsheet person.',
    ];

    /** @var list<array{string, string}> [headline, body] for director reviews; placeholder {name} */
    public const DIRECTOR = [
        ['Distinctive voice', 'You can recognise a {name} film within minutes. Not every one works, but they are never boring.'],
        ['Underrated', '{name} deserves more attention. Their best work balances tone better than most bigger names.'],
        ['Consistent craft', 'Solid, intelligent film-making from {name}. Rarely flashy, almost always well judged.'],
        ['Hit and miss', 'When {name} is on form the results are great; when not, the films drift. Still worth following.'],
        ['Great with actors', 'Performances in {name}\'s films feel lived-in. That alone makes them worth seeking out.'],
    ];
}
