<?php

declare(strict_types=1);

namespace Awd\RatingBundle\Tests;

use Awd\RatingBundle\Calculator\RatingCalculator;
use Awd\RatingBundle\Form\Type\StarRatingType;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use Symfony\Component\Form\PreloadedExtension;
use Symfony\Component\Form\Test\TypeTestCase;

// Symfony's TypeTestCase::setUp() creates an EventDispatcher mock with no expectations (PHPUnit 13 notice).
#[AllowMockObjectsWithoutExpectations]
final class StarRatingTypeTest extends TypeTestCase
{
    protected function getExtensions(): array
    {
        return [new PreloadedExtension([new StarRatingType(new RatingCalculator(scale: 5))], [])];
    }

    public function testSubmitsAnIntegerWithinScale(): void
    {
        $form = $this->factory->create(StarRatingType::class);
        $form->submit('4');

        self::assertTrue($form->isSynchronized());
        self::assertSame(4, $form->getData());
    }
}
