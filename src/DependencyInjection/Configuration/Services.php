<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\DependencyInjection\Configuration;

use Shrikeh\Cqrs\Bus\CommandBus;
use Shrikeh\Cqrs\Bus\QueryBus;
use Shrikeh\SymfonyCqrs\Bus\SymfonyCommandBus;
use Shrikeh\SymfonyCqrs\Bus\SymfonyQueryBus;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\Loader\Configurator\ServicesConfigurator;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class Services
{
    public function __invoke(ContainerConfigurator $container): ContainerConfigurator
    {
        $services = $this->services($container);
        $services->set('shrikeh.cqrs.bus.command', SymfonyCommandBus::class)
            ->autowire()
            ->autoconfigure()
            ->bind(
                MessageBusInterface::class,
                new Reference('shrikeh.cqrs.message_bus.command'),
            );

        $services->alias(CommandBus::class, 'shrikeh.cqrs.bus.command');

        $services->set('shrikeh.cqrs.bus.query', SymfonyQueryBus::class)
            ->autowire()
            ->autoconfigure()
            ->bind(
                MessageBusInterface::class,
                new Reference('shrikeh.cqrs.message_bus.query'),
            );

        $services->alias(QueryBus::class, 'shrikeh.cqrs.bus.query');

        return $container;
    }

    private function services(ContainerConfigurator $container): ServicesConfigurator
    {
        $services = $container->services();
        $services->defaults()->autowire()->autoconfigure()->private();

        return $services;
    }
}
