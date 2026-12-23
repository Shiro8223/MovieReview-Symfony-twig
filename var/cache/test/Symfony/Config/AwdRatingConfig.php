<?php

namespace Symfony\Config;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class AwdRatingConfig implements \Symfony\Component\Config\Builder\ConfigBuilderInterface
{
    private $scale;
    private $confidenceThreshold;
    private $priorMean;
    private $_usedProperties = [];
    private $_hasDeprecatedCalls = false;

    /**
     * Number of stars in the rating scale.
     * @default 5
     * @param ParamConfigurator|int $value
     * @return $this
     * @deprecated since Symfony 7.4
     */
    public function scale($value): static
    {
        $this->_hasDeprecatedCalls = true;
        $this->_usedProperties['scale'] = true;
        $this->scale = $value;

        return $this;
    }

    /**
     * Votes required before an item's own average dominates its weighted rating ("m").
     * @default 3
     * @param ParamConfigurator|int $value
     * @return $this
     * @deprecated since Symfony 7.4
     */
    public function confidenceThreshold($value): static
    {
        $this->_hasDeprecatedCalls = true;
        $this->_usedProperties['confidenceThreshold'] = true;
        $this->confidenceThreshold = $value;

        return $this;
    }

    /**
     * Prior mean "C" used when no runtime mean is supplied. Null = midpoint of the scale.
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     * @deprecated since Symfony 7.4
     */
    public function priorMean($value): static
    {
        $this->_hasDeprecatedCalls = true;
        $this->_usedProperties['priorMean'] = true;
        $this->priorMean = $value;

        return $this;
    }

    public function getExtensionAlias(): string
    {
        return 'awd_rating';
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('scale', $config)) {
            $this->_usedProperties['scale'] = true;
            $this->scale = $config['scale'];
            unset($config['scale']);
        }

        if (array_key_exists('confidence_threshold', $config)) {
            $this->_usedProperties['confidenceThreshold'] = true;
            $this->confidenceThreshold = $config['confidence_threshold'];
            unset($config['confidence_threshold']);
        }

        if (array_key_exists('prior_mean', $config)) {
            $this->_usedProperties['priorMean'] = true;
            $this->priorMean = $config['prior_mean'];
            unset($config['prior_mean']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['scale'])) {
            $output['scale'] = $this->scale;
        }
        if (isset($this->_usedProperties['confidenceThreshold'])) {
            $output['confidence_threshold'] = $this->confidenceThreshold;
        }
        if (isset($this->_usedProperties['priorMean'])) {
            $output['prior_mean'] = $this->priorMean;
        }
        if ($this->_hasDeprecatedCalls) {
            trigger_deprecation('symfony/config', '7.4', 'Calling any fluent method on "%s" is deprecated; pass the configuration to the constructor instead.', $this::class);
        }

        return $output;
    }

}
