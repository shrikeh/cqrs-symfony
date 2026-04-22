<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Bus\Middleware;

use Shrikeh\Cqrs\Message;
use Shrikeh\SymfonyCqrs\Correlation\CorrelationIdFactory;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;
use Symfony\Component\Messenger\Stamp\HandlerArgumentsStamp;

final readonly class CorrelationId implements MiddlewareInterface
{
    public function __construct(public CorrelationIdFactory $correlationIdFactory)
    {
    }

    public function handle(Envelope $envelope, StackInterface $stack): Envelope
    {
        $envelope = $envelope->with(new HandlerArgumentsStamp(
            $this->addCorrelation($envelope->getMessage()),
        ));

        return $stack->next()->handle($envelope, $stack);
    }

    private function addCorrelation(object $message): array
    {
        if (!$message instanceof Message) {
            return [];
        }
        return [
            ($this->correlationIdFactory)($message),
        ];
    }
}
