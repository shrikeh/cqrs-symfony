<?php

declare(strict_types=1);

namespace Api\Http;

use Psr\Http\Message\ServerRequestInterface;
use Shrikeh\Adr\MessageFactory\CommandFactory;
use Shrikeh\Cqrs\Message\Command;

interface RequestCommandFactory extends CommandFactory
{
    public function __invoke(ServerRequestInterface $request): Command;
}
