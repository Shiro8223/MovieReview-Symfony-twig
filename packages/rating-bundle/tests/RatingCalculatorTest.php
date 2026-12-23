<?php

declare(strict_types=1);

namespace Awd\RatingBundle\Tests;

use Awd\RatingBundle\Calculator\RatingCalculator;
use PHPUnit\Framework\TestCase;

final class RatingCalculatorTest extends TestCase
{
    public function testWeightedRatingPullsSparseItemsTowardsThePrior(): void
    {
        $calc = new RatingCalculator(scale: 5, confidenceThreshold: 3);

        // One 5-star vote against a prior of 3.0: (1/4)*5 + (3/4)*3 = 3.5
        self::assertEqualsWithDelta(3.5, $calc->weightedRating(5.0, 1, 3.0), 1e-9);

        // 100 votes averaging 4.6 barely move: (100/103)*4.6 + (3/103)*3 ≈ 4.5534
        self::assertEqualsWithDelta(4.5534, $calc->weightedRating(4.6, 100, 3.0), 1e-4);

        // ...so the well-reviewed film correctly outranks the single 5-star film.
        self::assertGreaterThan($calc->weightedRating(5.0, 1, 3.0), $calc->weightedRating(4.6, 100, 3.0));
    }
}
