<?php

declare(strict_types=1);

namespace Api\Bundle;

use Shrikeh\SymfonyCqrs\DependencyInjection\Compiler\CommandSetup;
use Shrikeh\SymfonyCqrs\DependencyInjection\Compiler\QuerySetup;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class Cqrs extends AbstractBundle
{
    public const string QUERY_BUS_NAME = 'query.bus';

    public const string COMMAND_BUS_NAME = 'command.bus';

    public const int DEFAULT_PRIORITY = 1000;

    public function __construct(
        private readonly string $queryBusVariableName = QuerySetup::DEFAULT_BUS_VARIABLE_NAME,
        private readonly string $commandBusVariableName = CommandSetup::DEFAULT_BUS_VARIABLE_NAME,
        private readonly int $priority = self::DEFAULT_PRIORITY,
    ) {
    }

    public function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(
            pass: new QuerySetup(
                busId: self::QUERY_BUS_NAME,
                busVariableName: $this->queryBusVariableName,
            ),
            priority: $this->priority,
        )->addCompilerPass(
            pass: new CommandSetup(
                busId: self::COMMAND_BUS_NAME,
                busVariableName: $this->commandBusVariableName,
            ),
            priority: $this->priority,
        );

        parent::build($container);
    }
}
