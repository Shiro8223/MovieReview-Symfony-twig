<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Genre;
use App\Entity\Movie;
use App\Form\DataTransformer\PeopleToNamesTransformer;
use App\Form\DataTransformer\PersonToNameTransformer;
use App\Repository\GenreRepository;
use App\Service\PersonResolver;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;

/**
 * @extends AbstractType<Movie>
 */
final class MovieType extends AbstractType
{
    public function __construct(private readonly PersonResolver $personResolver)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'attr' => ['placeholder' => 'e.g. Heat', 'autocomplete' => 'off'],
            ])
            ->add('releaseYear', IntegerType::class, [
                'label' => 'Release year',
                'attr' => ['min' => Movie::FIRST_FILM_YEAR, 'max' => (int) date('Y') + 5, 'placeholder' => (string) date('Y')],
            ])
            ->add('runningTime', IntegerType::class, [
                'label' => 'Running time (minutes)',
                'attr' => ['min' => 1, 'max' => 900, 'placeholder' => '120'],
            ])
            ->add('director', TextType::class, [
                'help' => 'Start typing: existing people are suggested.',
                'attr' => ['list' => 'people-datalist', 'autocomplete' => 'off'],
                'invalid_message' => 'Please enter a valid name.',
            ])
            ->add('cast', TextareaType::class, [
                'label' => 'Cast',
                'help' => 'Separate actors with commas, e.g. "Al Pacino, Robert De Niro".',
                'attr' => ['rows' => 2],
                'invalid_message' => 'Please enter valid names.',
            ])
            ->add('genres', EntityType::class, [
                'class' => Genre::class,
                'choice_label' => 'name',
                'multiple' => true,
                'expanded' => true,
                'help' => 'Choose one to three.',
                'query_builder' => static fn (GenreRepository $repository): QueryBuilder => $repository->createOrderedQueryBuilder(),
            ])
            ->add('synopsis', TextareaType::class, [
                'required' => false,
                'help' => 'A spoiler-free summary in your own words.',
                'attr' => ['rows' => 4],
            ])
            ->add('posterFile', FileType::class, [
                'label' => 'Poster / cover art',
                'mapped' => false,   // the controller hands the file to ImageUploader
                'required' => false,
                'help' => 'JPEG, PNG or WebP, up to 4 MB.',
                'attr' => ['accept' => 'image/jpeg,image/png,image/webp', 'data-action' => 'image-preview#preview'],
                'constraints' => [
                    new Image(
                        maxSize: '4M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Please upload a JPEG, PNG or WebP image.',
                        maxWidth: 4000,
                        maxHeight: 6000,
                    ),
                ],
            ]);

        $builder->get('director')->addModelTransformer(new PersonToNameTransformer($this->personResolver));
        $builder->get('cast')->addModelTransformer(new PeopleToNamesTransformer($this->personResolver));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Movie::class]);
    }
}
