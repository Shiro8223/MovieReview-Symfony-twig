<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Genre;
use App\Repository\GenreRepository;
use App\Search\MovieSearchCriteria;
use Awd\RatingBundle\Form\Type\StarRatingType;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SearchType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * The faceted search sidebar. Submitted with GET so every search is a shareable, bookmarkable URL;
 * CSRF protection is therefore off (it is read-only and changes nothing on the server).
 *
 * @extends AbstractType<MovieSearchCriteria>
 */
final class MovieSearchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $currentDecade = intdiv((int) date('Y'), 10) * 10;
        $decades = [];
        for ($d = $currentDecade; $d >= 1920; $d -= 10) {
            $decades[$d.'s'] = $d;
        }

        $builder
            ->add('q', SearchType::class, [
                'label' => 'Search',
                'required' => false,
                'attr' => ['placeholder' => 'Title, director or actor...'],
            ])
            ->add('genres', EntityType::class, [
                'class' => Genre::class,
                'choice_label' => 'name',
                'choice_value' => 'slug',   // ?genres[]=crime rather than ?genres[]=7
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'query_builder' => static fn (GenreRepository $repository): QueryBuilder => $repository->createOrderedQueryBuilder(),
            ])
            ->add('decade', ChoiceType::class, [
                'choices' => $decades,
                'required' => false,
                'placeholder' => 'Any decade',
            ])
            // Five clickable stars ("N stars & up"), reusing the star widget from awd/rating-bundle.
            ->add('rating', StarRatingType::class, [
                'label' => 'Average rating',
                'required' => false,
                'choice_label' => static fn (int $stars): string => 5 === $stars ? '5 stars only' : $stars.' stars and up',
            ])
            // Two-handle running-time slider (rendered by the template as range inputs, 30-minute steps).
            ->add('rtmin', IntegerType::class, ['property_path' => 'runtimeMin', 'required' => false, 'label' => 'Shortest'])
            ->add('rtmax', IntegerType::class, ['property_path' => 'runtimeMax', 'required' => false, 'label' => 'Longest'])
            ->add('sort', ChoiceType::class, [
                'label' => 'Sort by',
                'choices' => MovieSearchCriteria::SORTS,
                'empty_data' => MovieSearchCriteria::SORT_TOP, // e.g. a bare "?page=2" URL
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MovieSearchCriteria::class,
            'method' => 'GET',
            'csrf_protection' => false,
            'allow_extra_fields' => true, // e.g. ?page=2
        ]);
    }

    /** Empty prefix => clean query-string names (?q=...) instead of ?movie_search[q]=... */
    public function getBlockPrefix(): string
    {
        return '';
    }
}
