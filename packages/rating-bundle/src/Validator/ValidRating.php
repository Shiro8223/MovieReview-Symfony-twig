<?php

declare(strict_types=1);

namespace Awd\RatingBundle\Validator;

use Symfony\Component\Validator\Constraint;

/**
 * Asserts that a value is a whole-star rating within the bundle's configured scale.
 *
 *     #[ValidRating]
 *     private ?int $rating = null;
 *
 * Keeping the rule here (rather than a hard-coded Range(1, 5) on every entity) means the scale is
 * defined once, in config/packages/awd_rating.yaml.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
final class ValidRating extends Constraint
{
    public string $message = 'Please choose a rating between 1 and {{ max }} stars.';

    public function __construct(?string $message = null, ?array $groups = null, mixed $payload = null)
    {
        parent::__construct(null, $groups, $payload);
        $this->message = $message ?? $this->message;
    }

    public function validatedBy(): string
    {
        return 'awd_rating.validator.valid_rating';
    }
}
