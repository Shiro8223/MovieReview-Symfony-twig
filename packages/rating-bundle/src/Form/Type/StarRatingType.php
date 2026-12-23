<?php

declare(strict_types=1);

namespace Awd\RatingBundle\Form\Type;

use Awd\RatingBundle\Calculator\RatingCalculator;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * A 1..N star picker.
 *
 * Built on ChoiceType (expanded radios) so it keeps native validation, keyboard navigation and
 * works without JavaScript; the bundle's form theme (star_rating_widget block) restyles it as stars.
 *
 * Usage:  $builder->add('rating', StarRatingType::class);
 *
 * @extends AbstractType<int>
 */
final class StarRatingType extends AbstractType
{
    public function __construct(private readonly RatingCalculator $calculator)
    {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $scale = $this->calculator->getScale();
        $values = range(1, $scale);

        $resolver->setDefaults([
            'choices' => array_combine(array_map(static fn (int $v): string => (string) $v, $values), $values),
            'expanded' => true,
            'multiple' => false,
            'placeholder' => false,
            'choice_label' => static fn (int $value): string => 1 === $value ? '1 star' : $value.' stars',
            'scale' => $scale,
        ]);
        $resolver->setAllowedTypes('scale', 'int');
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['scale'] = $options['scale'];
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'star_rating';
    }
}
