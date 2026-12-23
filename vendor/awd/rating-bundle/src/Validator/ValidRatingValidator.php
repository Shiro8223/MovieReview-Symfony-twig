<?php

declare(strict_types=1);

namespace Awd\RatingBundle\Validator;

use Awd\RatingBundle\Calculator\RatingCalculator;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

final class ValidRatingValidator extends ConstraintValidator
{
    public function __construct(private readonly RatingCalculator $calculator)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ValidRating) {
            throw new UnexpectedTypeException($constraint, ValidRating::class);
        }

        // Null is left to NotNull/NotBlank, as with Symfony's built-in constraints.
        if (null === $value) {
            return;
        }

        if (!\is_int($value)) {
            throw new UnexpectedValueException($value, 'int');
        }

        if (!$this->calculator->isValid($value)) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ max }}', (string) $this->calculator->getScale())
                ->addViolation();
        }
    }
}
