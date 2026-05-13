<?php

declare(strict_types=1);

namespace Api\Bundle\Compiler\Traits;

use ReflectionMethod;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;

trait GetClassConstructor
{
    private function getDefinitionClassConstructor(
        ContainerBuilder $builder,
        Definition $definition,
    ): ?ReflectionMethod {
        $reflection = $builder->getReflectionClass($definition->getClass(), false);
        if (!$reflection || $reflection->hasMethod('__construct') !== true) {
            return null;
        }

        return $reflection->getConstructor();
    }
}
