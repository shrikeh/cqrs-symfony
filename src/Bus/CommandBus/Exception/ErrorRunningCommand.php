<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Bus\CommandBus\Exception;

use RuntimeException;
use Shrikeh\Cqrs\Bus\CommandBus\Exception\CommandBusException;
use Shrikeh\Cqrs\Bus\Exception\MessageBusException;
use Shrikeh\Cqrs\Message\Command;

final class ErrorRunningCommand extends RuntimeException implements CommandBusException
{
    public function __construct(
        public readonly Command $command,
        MessageBusException $previous,
    ) {
        parent::__construct(
            message: sprintf('Error running Command: %s', get_class($this->command)),
            previous: $previous,
        );
    }
}
