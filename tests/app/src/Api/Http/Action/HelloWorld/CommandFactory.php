<?php

declare(strict_types=1);

namespace Api\Http\Action\HelloWorld;

use Api\Http\RequestCommandFactory;
use Cqrs\Command\HelloWorld;
use Psr\Http\Message\ServerRequestInterface;
use Shrikeh\Cqrs\Message\Command;

final readonly class CommandFactory implements RequestCommandFactory
{

    public function __invoke(ServerRequestInterface $request): HelloWorld
    {
        return new HelloWorld();
    }
}
