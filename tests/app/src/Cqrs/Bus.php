<?php

declare(strict_types=1);

namespace Cqrs;

enum Bus: string
{
    case QUERY = 'bus.query';
    case COMMAND = 'bus.command';
}
