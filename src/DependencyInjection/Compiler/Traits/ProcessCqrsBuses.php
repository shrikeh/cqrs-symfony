<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\DependencyInjection\Compiler\Traits;

use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\Messenger\MessageBusInterface;

trait ProcessCqrsBuses
{
    private function processCqrsBus(
        ContainerBuilder $container,
        string $busId,
        string $busVariableName,
    ): void {
        foreach ($container->getDefinitions() as $definition) {
            if (!$definition->isAutowired() || $definition->isAbstract()) {
                continue;
            }

            if ($constructor = $this->getDefinitionClassConstructor($container, $definition)) {
                foreach ($constructor->getParameters() as $param) {
                    if ($this->isBusParam($param, $busVariableName)) {
                        $definition->setArgument(sprintf('$%s', $busVariableName), new Reference($busId));
                    }
                }
            }
        }
    }

    private function isBusParam(ReflectionParameter $param, string $busVariableName): bool
    {
        $type = $param->getType();

        if (!$type instanceof ReflectionNamedType) {
            return false;
        }

        return (
            !$type->isBuiltin() &&
            $type->getName() === MessageBusInterface::class &&
            $param->getName() === $busVariableName
        );
    }

    abstract private function getDefinitionClassConstructor(
        ContainerBuilder $builder,
        Definition $definition,
    ): ?ReflectionMethod;
}
