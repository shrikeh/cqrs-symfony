<?php

declare(strict_types=1);

namespace Cqrs\Command;

use Shrikeh\Cqrs\Message\Command;
use Shrikeh\Cqrs\Message\Command\Attribute\AsCommand;

#[AsCommand]
final readonly class HelloWorld implements Command
{

}
