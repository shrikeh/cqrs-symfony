<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Bus;


use Shrikeh\Cqrs\Bus\CommandBus;
use Shrikeh\Cqrs\Bus\CommandBus\Attribute\AsCommandBus;
use Shrikeh\Cqrs\Bus\Exception\MessageBusException;
use Shrikeh\Cqrs\Message\Command;
use Shrikeh\Cqrs\Message\Result;
use Shrikeh\SymfonyCqrs\Bus\CommandBus\Exception\ErrorRunningCommand;
use Shrikeh\SymfonyCqrs\Bus\Exception\SymfonyMessageBusError;
use Symfony\Component\Messenger\Exception\ExceptionInterface as SymfonyMessageBusException;
use Shrikeh\SymfonyCqrs\Bus\Traits\ResultAssertion;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommandBus]
final class SymfonyCommandBus implements CommandBus
{
    use HandleTrait;
    use ResultAssertion;
    public function __construct(MessageBusInterface $messageBus)
    {
        $this->messageBus = $messageBus;
    }


    public function __invoke(Command $command): Result
    {
        try {
            return $this->handleCommand($command);
        } catch (MessageBusException $exc) {
            throw new ErrorRunningCommand($command, $exc);
        }
    }

    /**
     * @param Command $command
     * @return Result
     * @throws MessageBusException
     */
    private function handleCommand(Command $command): Result
    {
        try {
            return $this->assertResult($command, $this->handle($command));
        } catch (SymfonyMessageBusException $exc) {
            throw new SymfonyMessageBusError($command, $exc);
        }
    }
}
