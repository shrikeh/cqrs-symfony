<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\DependencyInjection\Compiler;

use Api\Bundle\Compiler\Traits\GetClassConstructor;
use Api\Bundle\Cqrs;
use Shrikeh\Cqrs\Handler\QueryHandler;
use Shrikeh\SymfonyCqrs\DependencyInjection\Compiler\Traits\ProcessCqrsBuses;
use Shrikeh\SymfonyCqrs\DependencyInjection\Compiler\Traits\ProcessCqrsHandlers;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final readonly class QuerySetup implements CompilerPassInterface
{
    use ProcessCqrsHandlers;
    use GetClassConstructor;
    use ProcessCqrsBuses;

    public const string DEFAULT_BUS_VARIABLE_NAME = 'queryBus';

    public function __construct(
        private string $busId = Cqrs::QUERY_BUS_NAME,
        private string $busVariableName = self::DEFAULT_BUS_VARIABLE_NAME,
        private string $handlerInterface = QueryHandler::class,
    ) {
    }

    public function process(ContainerBuilder $container): void
    {
        $this->processCqrsBus(
            container: $container,
            busId: $this->busId,
            busVariableName: $this->busVariableName,
        );
        $this->processCqrsBusHandlers($container, $this->busId);
    }
    private function getHandlerInterface(): string
    {
        return $this->handlerInterface;
    }
}
