<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs;

use Shrikeh\SymfonyCqrs\DependencyInjection\Extension;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class Cqrs extends AbstractBundle
{
    public const string DEFAULT_NAME = 'shrikeh_cqrs';

    public function __construct(string $name = self::DEFAULT_NAME)
    {
        $this->name = $name;
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        parent::configure($definition);

    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        return new Extension(
            $this->name,
        );
    }
}
