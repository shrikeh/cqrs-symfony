<?php

declare(strict_types=1);

namespace Api\Http\Action;

use Api\Http\HttpAction;
use Api\Http\RequestCommandFactory;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Shrikeh\Adr\Action\Command\Attribute\AsCommandAction;
use Shrikeh\Adr\Action\Command\Traits\HandleCommand;
use Shrikeh\Cqrs\Bus\CommandBus;

#[AsCommandAction]
final readonly class HelloWorld implements HttpAction
{

    use HandleCommand;

    public function __construct(
        private RequestCommandFactory $requestCommandFactory,
        private CommandBus $commandBus,
    ) {

    }

    public function __invoke(ServerRequestInterface $request): ResponseInterface
    {
        $command = ($this->requestCommandFactory)($request);
        $this->handle($command);

        return new Response();
    }
}
