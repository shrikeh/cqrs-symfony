<?php

declare(strict_types=1);

namespace Shrikeh\SymfonyCqrs\Correlation;

use Shrikeh\Cqrs\Message;
use Shrikeh\Cqrs\Message\Type;
use Stringable;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV5;
use Symfony\Component\Uid\UuidV6;

final readonly class CorrelationId implements Stringable
{
    public static function fromMessage(Message $message): self
    {
        $oid = self::oid(Type::fromMessage($message));

        return new self(Uuid::fromString(UuidV6::generate(node: $oid)));
    }

    private static function oid(Type $type): Uuid
    {
        $namespace = UuidV5::fromString(Uuid::NAMESPACE_OID);

        return Uuid::v5($namespace, $type->value);
    }

    private function __construct(private Uuid $uuid)
    {
    }

    public function __toString(): string
    {
        return $this->uuid->toString();
    }
}
