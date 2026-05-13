<?php

declare(strict_types=1);

namespace Api\Http;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Shrikeh\Adr\Action;

interface HttpAction extends Action
{
    public function __invoke(ServerRequestInterface $request): ResponseInterface;
}
