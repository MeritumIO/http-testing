<?php

namespace Meritum\HttpTesting\Test;

use PHPUnit\Framework\TestCase;
use Meritum\HttpTesting\HttpTestingTrait;
use Psr\Http\Server\RequestHandlerInterface;
use Meritum\HttpTesting\Test\Fixtures\SpyRequestHandler;

final class HttpTestingTraitTest extends TestCase
{
    use HttpTestingTrait;

    private SpyRequestHandler $handler;

    private int $handlerResolutions = 0;

    protected function setUp(): void
    {
        $this->handler            = new SpyRequestHandler();
        $this->handlerResolutions = 0;
    }

    protected function getRequestHandler(): RequestHandlerInterface
    {
        $this->handlerResolutions++;

        return $this->handler;
    }

    public function test_get_sends_a_get_request(): void
    {
        $this->get('/posts');

        $this->assertNotNull($this->handler->received);
        $this->assertSame('GET', $this->handler->received->getMethod());
    }

    public function test_post_sends_a_post_request_with_a_body(): void
    {
        $this->post('/posts', ['title' => 'Hello']);

        $this->assertNotNull($this->handler->received);
        $this->assertSame('POST', $this->handler->received->getMethod());
        $this->assertSame(['title' => 'Hello'], json_decode((string) $this->handler->received->getBody(), true));
    }

    public function test_put_sends_a_put_request(): void
    {
        $this->put('/posts/1', ['title' => 'Hello']);

        $this->assertNotNull($this->handler->received);
        $this->assertSame('PUT', $this->handler->received->getMethod());
    }

    public function test_patch_sends_a_patch_request(): void
    {
        $this->patch('/posts/1', ['title' => 'Hello']);

        $this->assertNotNull($this->handler->received);
        $this->assertSame('PATCH', $this->handler->received->getMethod());
    }

    public function test_delete_sends_a_delete_request(): void
    {
        $this->delete('/posts/1');

        $this->assertNotNull($this->handler->received);
        $this->assertSame('DELETE', $this->handler->received->getMethod());
    }

    public function test_head_sends_a_head_request(): void
    {
        $this->head('/posts');

        $this->assertNotNull($this->handler->received);
        $this->assertSame('HEAD', $this->handler->received->getMethod());
    }

    public function test_options_sends_an_options_request(): void
    {
        $this->options('/posts');

        $this->assertNotNull($this->handler->received);
        $this->assertSame('OPTIONS', $this->handler->received->getMethod());
    }

    public function test_the_request_handler_is_resolved_only_once(): void
    {
        $this->get('/posts');
        $this->post('/posts');
        $this->delete('/posts/1');

        $this->assertSame(1, $this->handlerResolutions);
    }
}
