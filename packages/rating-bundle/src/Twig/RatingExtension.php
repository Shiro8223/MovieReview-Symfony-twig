<?php

declare(strict_types=1);

namespace Awd\RatingBundle\Twig;

use Awd\RatingBundle\Calculator\RatingCalculator;
use Awd\RatingBundle\Model\RatingSummary;
use Twig\Environment;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Twig helpers:
 *
 *   {{ awd_rating_stars(4.5) }}                    read-only stars (full / half / empty)
 *   {{ awd_rating_stars(3, {size: 'lg'}) }}
 *   {{ awd_rating_summary(summary) }}               histogram for a RatingSummary
 *   {{ awd_weighted_rating(avg, votes, prior) }}    Bayesian weighted rating (float)
 *   {{ awd_rating_scale() }}                        configured scale (int)
 */
final class RatingExtension extends AbstractExtension
{
    public function __construct(private readonly RatingCalculator $calculator)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('awd_rating_stars', $this->renderStars(...), ['needs_environment' => true, 'is_safe' => ['html']]),
            new TwigFunction('awd_rating_summary', $this->renderSummary(...), ['needs_environment' => true, 'is_safe' => ['html']]),
            new TwigFunction('awd_weighted_rating', $this->calculator->weightedRating(...)),
            new TwigFunction('awd_rating_scale', $this->calculator->getScale(...)),
        ];
    }

    /**
     * @param array{size?: 'sm'|'md'|'lg', show_value?: bool} $options
     */
    public function renderStars(Environment $twig, int|float|null $value, array $options = []): string
    {
        $value = (float) ($value ?? 0);
        $parts = $this->calculator->starParts($value);

        $stars = array_merge(
            array_fill(0, $parts['full'], 'full'),
            array_fill(0, $parts['half'], 'half'),
            array_fill(0, $parts['empty'], 'empty'),
        );

        return $twig->render('@AwdRating/stars.html.twig', [
            'value' => $value,
            'scale' => $this->calculator->getScale(),
            'stars' => $stars,
            'size' => $options['size'] ?? 'md',
            'show_value' => $options['show_value'] ?? false,
        ]);
    }

    public function renderSummary(Environment $twig, RatingSummary $summary): string
    {
        return $twig->render('@AwdRating/summary.html.twig', ['summary' => $summary]);
    }
}
