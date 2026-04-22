<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Bus\Traits;

use Shrikeh\Cqrs\Message;
use Shrikeh\Cqrs\Message\Result;
use Shrikeh\SymfonyCqrs\Bus\Exception\MessageBusDidNotReturnAResult;

trait ResultAssertion
{
    private function assertResult(Message $message, mixed $result): Result
    {
        if (!$result instanceof Result) {
            throw new MessageBusDidNotReturnAResult($message, $result);
        }
    }
}
