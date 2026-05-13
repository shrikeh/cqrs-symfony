<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Bus;

use Shrikeh\Cqrs\Bus\Exception\MessageBusException;
use Shrikeh\Cqrs\Bus\QueryBus;
use Shrikeh\Cqrs\Bus\QueryBus\Attribute\AsQueryBus;
use Shrikeh\Cqrs\Message\Query;
use Shrikeh\Cqrs\Message\Result;
use Shrikeh\SymfonyCqrs\Bus\Exception\SymfonyMessageBusError;
use Shrikeh\SymfonyCqrs\Bus\QueryBus\Exception\ErrorRunningQuery;
use Shrikeh\SymfonyCqrs\Bus\Traits\ResultAssertion;
use Symfony\Component\Messenger\Exception\ExceptionInterface as SymfonyMessageBusException;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsQueryBus]
final class SymfonyQueryBus implements QueryBus
{
    use HandleTrait;
    use ResultAssertion;
    public function __construct(MessageBusInterface $messageBus)
    {
        $this->messageBus = $messageBus;
    }


    public function __invoke(Query $query): Result
    {
        try {
            return $this->handleQuery($query);
        } catch (MessageBusException $exc) {
            throw new ErrorRunningQuery($query, $exc);
        }
    }

    /**
     * @param Query $query
     * @return Result
     * @throws MessageBusException
     */
    private function handleQuery(Query $query): Result
    {
        try {
            return $this->assertResult($query, $this->handle($query));
        } catch (SymfonyMessageBusException $exc) {
            throw new SymfonyMessageBusError($query, $exc);
        }
    }
}
