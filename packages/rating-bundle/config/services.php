<?php

declare(strict_types=1);

use Awd\RatingBundle\Calculator\RatingCalculator;
use Awd\RatingBundle\Form\Type\StarRatingType;
use Awd\RatingBundle\Twig\RatingExtension;
use Awd\RatingBundle\Validator\ValidRatingValidator;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\abstract_arg;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

/*
 * Reusable bundles should NOT rely on autowiring/auto-discovery of their own classes
 * (Symfony best practice for shareable bundles): every service gets an explicit, prefixed id
 * and an alias for the class name so that host applications can still autowire it.
 */
return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set('awd_rating.calculator', RatingCalculator::class)
        ->args([
            abstract_arg('scale (set by AwdRatingBundle::loadExtension)'),
            abstract_arg('confidence threshold'),
            abstract_arg('prior mean'),
        ]);
    $services->alias(RatingCalculator::class, 'awd_rating.calculator');

    $services->set('awd_rating.form.star_rating', StarRatingType::class)
        ->args([service('awd_rating.calculator')])
        ->tag('form.type');

    $services->set('awd_rating.twig.extension', RatingExtension::class)
        ->args([service('awd_rating.calculator')])
        ->tag('twig.extension');

    $services->set('awd_rating.validator.valid_rating', ValidRatingValidator::class)
        ->args([service('awd_rating.calculator')])
        ->tag('validator.constraint_validator', ['alias' => 'awd_rating.validator.valid_rating']);
};
