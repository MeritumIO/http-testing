<?php

namespace Meritum\HttpTesting\Test\Fixtures;

use Laminas\Diactoros\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ServerRequestInterface;

final class SpyRequestHandler implements RequestHandlerInterface
{
    public ?ServerRequestInterface $received = null;

    public function __construct(private readonly ResponseInterface $response = new Response()) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $this->received = $request;

        return $this->response;
    }
}
