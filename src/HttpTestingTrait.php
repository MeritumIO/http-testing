<?php

namespace Meritum\HttpTesting;

use Psr\Http\Server\RequestHandlerInterface;

trait HttpTestingTrait
{
    private ?Client $client = null;

    abstract protected function getRequestHandler(): RequestHandlerInterface;

    /**
     * @param array<non-empty-string, string|string[]> $headers
     * @param array<string, string> $queryParams
     */
    protected function get(string $uri, array $headers = [], array $queryParams = []): TestResponse
    {
        return $this->getClient()->request(__FUNCTION__, $uri, [], $headers, $queryParams);
    }

    /**
     * @param array<string, mixed>  $parsedBody
     * @param array<non-empty-string, string|string[]> $headers
     * @param array<string, string> $queryParams
     */
    protected function post(string $uri, array $parsedBody = [], array $headers = [], array $queryParams = []): TestResponse
    {
        return $this->getClient()->request(__FUNCTION__, $uri, $parsedBody, $headers, $queryParams);
    }

    /**
     * @param array<string, mixed>  $parsedBody
     * @param array<non-empty-string, string|string[]> $headers
     * @param array<string, string> $queryParams
     */
    protected function put(string $uri, array $parsedBody = [], array $headers = [], array $queryParams = []): TestResponse
    {
        return $this->getClient()->request(__FUNCTION__, $uri, $parsedBody, $headers, $queryParams);
    }

    /**
     * @param array<string, mixed>  $parsedBody
     * @param array<non-empty-string, string|string[]> $headers
     * @param array<string, string> $queryParams
     */
    protected function patch(string $uri, array $parsedBody = [], array $headers = [], array $queryParams = []): TestResponse
    {
        return $this->getClient()->request(__FUNCTION__, $uri, $parsedBody, $headers, $queryParams);
    }

    /**
     * @param array<non-empty-string, string|string[]> $headers
     * @param array<string, string> $queryParams
     */
    protected function delete(string $uri, array $headers = [], array $queryParams = []): TestResponse
    {
        return $this->getClient()->request(__FUNCTION__, $uri, [], $headers, $queryParams);
    }

    /**
     * @param array<non-empty-string, string|string[]> $headers
     * @param array<string, string> $queryParams
     */
    protected function head(string $uri, array $headers = [], array $queryParams = []): TestResponse
    {
        return $this->getClient()->request(__FUNCTION__, $uri, [], $headers, $queryParams);
    }

    /**
     * @param array<non-empty-string, string|string[]> $headers
     * @param array<string, string> $queryParams
     */
    protected function options(string $uri, array $headers = [], array $queryParams = []): TestResponse
    {
        return $this->getClient()->request(__FUNCTION__, $uri, [], $headers, $queryParams);
    }

    private function getClient(): Client
    {
        if (null !== $this->client) {
            return $this->client;
        }

        return $this->client = new Client($this->getRequestHandler());
    }
}
