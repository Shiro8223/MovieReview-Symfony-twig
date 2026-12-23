<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\DirectorReview;
use App\Entity\Movie;
use App\Entity\Person;
use Awd\RatingBundle\Form\Type\StarRatingType;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Review of a director's work as a whole. The "stand-out film" choices are limited to the director's
 * own films (required "director" option), and the entity re-checks this in a Callback constraint.
 *
 * @extends AbstractType<DirectorReview>
 */
final class DirectorReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var Person $director */
        $director = $options['director'];

        $builder
            // Same reusable star picker as movie reviews (awd/rating-bundle).
            ->add('rating', StarRatingType::class, ['label' => 'Your rating of their work'])
            ->add('headline', TextType::class, [
                'attr' => ['placeholder' => 'What defines their films?', 'maxlength' => 120],
            ])
            ->add('body', TextareaType::class, [
                'label' => 'Your review',
                'help' => 'At least 30 characters. Style, themes, consistency, how they work with actors.',
                'attr' => ['rows' => 8],
            ])
            ->add('standoutFilm', EntityType::class, [
                'class' => Movie::class,
                'label' => 'Stand-out film (optional)',
                'required' => false,
                'placeholder' => 'No particular film',
                'query_builder' => static fn (EntityRepository $repo): QueryBuilder => $repo->createQueryBuilder('m')
                    ->where('m.director = :director')
                    ->setParameter('director', $director)
                    ->orderBy('m.releaseYear', 'ASC'),
                'choice_label' => static fn (Movie $movie): string => (string) $movie,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => DirectorReview::class]);
        $resolver->setRequired('director');
        $resolver->setAllowedTypes('director', Person::class);
    }
}
