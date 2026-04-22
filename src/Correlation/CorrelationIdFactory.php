<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Correlation;

use Shrikeh\Cqrs\Message;
use Shrikeh\SymfonyCqrs\Bus\Middleware\CorrelationId;

final readonly class CorrelationIdFactory
{
    public function __invoke(Message $message): CorrelationId
    {
    }
}
