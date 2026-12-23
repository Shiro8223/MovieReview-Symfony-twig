<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Review;
use Awd\RatingBundle\Form\Type\StarRatingType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<Review>
 */
final class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Star picker provided by the reusable awd/rating-bundle.
            ->add('rating', StarRatingType::class, ['label' => 'Your rating'])
            ->add('headline', TextType::class, [
                'attr' => ['placeholder' => 'Sum it up in a line', 'maxlength' => 120],
            ])
            ->add('body', TextareaType::class, [
                'label' => 'Your review',
                'help' => 'At least 30 characters. What worked, what didn\'t, and who would enjoy it?',
                'attr' => ['rows' => 8],
            ])
            ->add('containsSpoilers', CheckboxType::class, [
                'label' => 'This review contains spoilers',
                'required' => false,
                'help' => 'Spoiler reviews are blurred until a reader chooses to reveal them.',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Review::class]);
    }
}
