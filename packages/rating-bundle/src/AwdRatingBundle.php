<?php

declare(strict_types=1);

namespace Awd\RatingBundle;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * Reusable rating bundle.
 *
 * Uses the modern AbstractBundle API (Symfony >= 6.1): configuration tree, service loading and
 * prepend logic all live in this one class instead of separate Extension/Configuration classes.
 *
 * Example application config (config/packages/awd_rating.yaml):
 *
 *     awd_rating:
 *         scale: 5                 # number of stars
 *         confidence_threshold: 3  # "m" in the Bayesian formula
 *         prior_mean: ~            # "C"; null = supplied at runtime (e.g. global site mean)
 */
final class AwdRatingBundle extends AbstractBundle
{
    protected string $extensionAlias = 'awd_rating';

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->integerNode('scale')
                    ->info('Number of stars in the rating scale.')
                    ->min(3)->max(10)
                    ->defaultValue(5)
                ->end()
                ->integerNode('confidence_threshold')
                    ->info('Votes required before an item\'s own average dominates its weighted rating ("m").')
                    ->min(0)
                    ->defaultValue(3)
                ->end()
                ->scalarNode('prior_mean')
                    ->info('Prior mean "C" used when no runtime mean is supplied. Null = midpoint of the scale.')
                    ->defaultNull()
                    ->validate()
                        ->ifTrue(static fn (mixed $v): bool => null !== $v && !is_numeric($v))
                        ->thenInvalid('prior_mean must be a number or null, got %s.')
                    ->end()
                ->end()
            ->end();
    }

    /**
     * Registers the bundle's form theme so that every StarRatingType renders as stars
     * without the host application having to touch its twig.yaml.
     */
    public function prependExtension(ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $builder->prependExtensionConfig('twig', [
            'form_themes' => ['@AwdRating/form/star_rating_widget.html.twig'],
        ]);
    }

    /**
     * @param array{scale: int, confidence_threshold: int, prior_mean: int|float|string|null} $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import('../config/services.php');

        $container->services()
            ->get('awd_rating.calculator')
                ->arg(0, $config['scale'])
                ->arg(1, $config['confidence_threshold'])
                ->arg(2, null === $config['prior_mean'] ? null : (float) $config['prior_mean']);

        $container->parameters()->set('awd_rating.scale', $config['scale']);
    }

    // Note: AbstractBundle::getPath() already resolves to the bundle root (the parent of src/),
    // which is why templates/ and config/ live next to src/ rather than inside it.
}
