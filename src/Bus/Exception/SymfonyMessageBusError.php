<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Bus\Exception;

use Shrikeh\Cqrs\Bus\Exception\MessageBusException;
use Shrikeh\Cqrs\Message;
use Symfony\Component\Messenger\Exception\ExceptionInterface as SymfonyMessageBusException;
use RuntimeException;

final class SymfonyMessageBusError extends RuntimeException implements MessageBusException
{
    public function __construct(
        public readonly Message $cqrs,
        SymfonyMessageBusException $previous
    ) {
        parent::__construct(
            message: sprintf(
            'Could not handle message of type "%s": %s',
                get_class($cqrs),
                $previous->getMessage(),
            ),
            previous: $previous);
    }
}
