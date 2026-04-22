<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Bus\Exception;

use RuntimeException;
use Shrikeh\Cqrs\Bus\Exception\MessageBusException;
use Shrikeh\Cqrs\Message;

final class MessageBusDidNotReturnAResult extends RuntimeException implements MessageBusException
{
    public function __construct(
        public readonly Message $cqrs,
        public readonly mixed $result,
    ) {
        parent::__construct(
            message: sprintf('Message bus was expected to return an instance of "%s"', Result::class),
        );
    }
}
