<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;

final readonly class Configuration implements ConfigurationInterface
{

    public function __construct(private string $rootNode)
    {
    }

    public function getConfigTreeBuilder(): TreeBuilder
    {
        $tree = $this->treeBuilder();
        $tree->getRootNode()
            ->children()
            ->arrayNode('bus')

        return $tree;
    }

    private function treeBuilder(): TreeBuilder
    {
        return new TreeBuilder($this->rootNode);
    }
}
