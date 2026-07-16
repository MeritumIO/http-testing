<?php

namespace Meritum\HttpTesting\Test;

use Laminas\Diactoros\Response;
use PHPUnit\Framework\TestCase;
use Meritum\HttpTesting\Client;
use Meritum\HttpTesting\TestResponse;
use Meritum\HttpTesting\Test\Fixtures\SpyRequestHandler;

final class ClientTest extends TestCase
{
    public function test_request_returns_a_test_response_wrapping_the_handler_response(): void
    {
        $response = new Response();
        $handler  = new SpyRequestHandler($response);
        $client   = new Client($handler);

        $result = $client->request('GET', '/posts');

        $this->assertInstanceOf(TestResponse::class, $result);
        $this->assertSame($response, $result->getResponse());
    }

    public function test_request_uppercases_the_method(): void
    {
        $handler = new SpyRequestHandler();
        $client  = new Client($handler);

        $client->request('get', '/posts');

        $this->assertNotNull($handler->received);
        $this->assertSame('GET', $handler->received->getMethod());
    }

    public function test_request_normalizes_a_missing_leading_slash(): void
    {
        $handler = new SpyRequestHandler();
        $client  = new Client($handler);

        $client->request('GET', 'posts');

        $this->assertNotNull($handler->received);
        $this->assertSame('/posts', $handler->received->getUri()->getPath());
    }

    public function test_get_request_does_not_write_a_body(): void
    {
        $handler = new SpyRequestHandler();
        $client  = new Client($handler);

        $client->request('GET', '/posts');

        $this->assertNotNull($handler->received);
        $this->assertSame('', (string) $handler->received->getBody());
    }

    public function test_get_request_passes_query_params(): void
    {
        $handler = new SpyRequestHandler();
        $client  = new Client($handler);

        $client->request('GET', '/posts', queryParams: ['page' => '2']);

        $this->assertNotNull($handler->received);
        $this->assertSame(['page' => '2'], $handler->received->getQueryParams());
    }

    public function test_post_request_writes_the_parsed_body_as_json(): void
    {
        $handler = new SpyRequestHandler();
        $client  = new Client($handler);

        $client->request('POST', '/posts', ['title' => 'Hello']);

        $this->assertNotNull($handler->received);
        $this->assertSame(['title' => 'Hello'], json_decode((string) $handler->received->getBody(), true));
    }

    public function test_post_request_defaults_the_content_type_header(): void
    {
        $handler = new SpyRequestHandler();
        $client  = new Client($handler);

        $client->request('POST', '/posts', ['title' => 'Hello']);

        $this->assertNotNull($handler->received);
        $this->assertSame('application/json', $handler->received->getHeaderLine('Content-Type'));
    }

    public function test_post_request_does_not_override_an_explicit_content_type_header(): void
    {
        $handler = new SpyRequestHandler();
        $client  = new Client($handler);

        $client->request(
            'POST',
            '/posts',
            ['title' => 'Hello'],
            ['Content-Type' => 'application/vnd.api+json']
        );

        $this->assertNotNull($handler->received);
        $this->assertSame('application/vnd.api+json', $handler->received->getHeaderLine('Content-Type'));
    }

    public function test_delete_request_does_not_write_a_body(): void
    {
        $handler = new SpyRequestHandler();
        $client  = new Client($handler);

        $client->request('DELETE', '/posts/1');

        $this->assertNotNull($handler->received);
        $this->assertSame('', (string) $handler->received->getBody());
    }
}
