<?php

declare(strict_types=1);

namespace Api\Bundle\Compiler\Traits;

use Generator;
use Symfony\Component\DependencyInjection\ContainerBuilder;

trait GetTaggedClassDefinitions
{
    private function getServiceClassDefinitions(ContainerBuilder $builder, string $tag): Generator
    {
        foreach ($builder->findTaggedServiceIds($tag) as $serviceId => $tags) {
            $definition = $builder->getDefinition($serviceId);
            $class = $builder->getParameterBag()->resolveValue($definition->getClass());

            yield $class => $definition;
        }
    }
}
