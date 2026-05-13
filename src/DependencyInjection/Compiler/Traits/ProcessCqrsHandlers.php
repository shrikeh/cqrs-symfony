<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\DependencyInjection\Compiler\Traits;

use Generator;
use ReflectionClass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

trait ProcessCqrsHandlers
{
    private function processCqrsBusHandlers(
        ContainerBuilder $container,
        string $busName,
    ): void {
        $parameterBag = $container->getParameterBag();
        foreach ($this->busHandlers($parameterBag, ...$container->getDefinitions()) as $definition) {
             $definition->addTag('messenger.message_handler', ['bus' => $busName]);
        }
    }

    /**
     * @param ParameterBagInterface $parameterBag
     * @param Definition ...$definitions
     * @return Generator<Definition>
     */
    private function busHandlers(ParameterBagInterface $parameterBag, Definition ...$definitions): Generator
    {
        foreach ($definitions as $definition) {
            $serviceClass = $definition->getClass();
            if ($serviceClass && !$definition->isAbstract()) {
                $class = $parameterBag->resolveValue($serviceClass);
                if ((class_exists($class)) && ($this->isHandler(new ReflectionClass($class)))) {
                    yield $definition;
                }
            }
        }
    }
    private function isHandler(ReflectionClass $reflection): bool
    {
        if ($reflection->implementsInterface($this->getHandlerInterface())) {
            return true;
        }

        if ($reflection->getAttributes($this->getHandlerAttribute())) {
            return true;
        }

        return false;
    }

    abstract private function getHandlerInterface(): string;

    abstract private function getHandlerAttribute(): string;
}
