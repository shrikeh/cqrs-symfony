<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\DependencyInjection;

use SplFileInfo;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final readonly class Extension implements ExtensionInterface
{
    private Configuration $configuration;

    public function __construct(
        private string $alias,
        private SplFileInfo $configFile,
        ?Configuration $configuration,
    ) {
        $this->configuration = $configuration ?? new Configuration($this->alias);
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new PhpFileLoader($container, new FileLocator($this->configFile->getPath()));
        $loader->load($this->configFile->getFilename());

        $config = $this->processConfiguration($this->configuration, $configs);

        $definition = $container->getDefinition('shrikeh.cqrs.bus.command');
        $definition->replaceArgument(0, $config['twitter']['client_id']);
        $definition->replaceArgument(1, $config['twitter']['client_secret']);

    }

    public function getNamespace(): string
    {
        return 'shrikeh';
    }

    public function getXsdValidationBasePath(): bool
    {
        return false;
    }

    public function getAlias(): string
    {
        return $this->alias;
    }

    private function processConfiguration(ConfigurationInterface $configuration, array $configs): array
    {
        return (new Processor())->processConfiguration($configuration, $configs);
    }
}
