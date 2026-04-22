<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Bus\QueryBus\Exception;

use RuntimeException;
use Shrikeh\Cqrs\Bus\Exception\MessageBusException;
use Shrikeh\Cqrs\Bus\QueryBus\Exception\QueryBusException;
use Shrikeh\Cqrs\Message\Query;

final class ErrorRunningQuery extends RuntimeException implements QueryBusException
{
    public function __construct(
        public readonly Query $query,
        MessageBusException $previous,
    ) {
        parent::__construct(
            message: sprintf('Error running Query: %s', get_class($this->query)),
            previous: $previous,
        );
    }
}
