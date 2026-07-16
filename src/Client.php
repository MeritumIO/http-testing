<?php

namespace Meritum\HttpTesting;

use Laminas\Diactoros\Stream;
use Laminas\Diactoros\ServerRequest;
use Psr\Http\Server\RequestHandlerInterface;

final class Client
{
    public function __construct(private readonly RequestHandlerInterface $handler) {}

    /**
     * @param array<string, mixed>                     $parsedBody
     * @param array<non-empty-string, string|string[]>  $headers
     * @param array<string, string>                    $queryParams
     */
    public function request(string $method, string $uri, array $parsedBody = [], array $headers = [], array $queryParams = []): TestResponse
    {
        $method = strtoupper($method);

        $body = new Stream('php://temp', 'wb+');

        if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
            $headers['Content-Type'] ??= 'application/json';

            $body->write(json_encode($parsedBody, JSON_THROW_ON_ERROR));
            $body->rewind();
        }

        $request = new ServerRequest(
            [],
            [],
            '/' . ltrim($uri, '/'),
            $method,
            $body,
            $headers,
            [],
            $queryParams
        );

        $response = $this->handler->handle($request);

        return new TestResponse($response);
    }
}
