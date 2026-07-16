<?php

namespace Meritum\HttpTesting\Test;

use PHPUnit\Framework\TestCase;
use Laminas\Diactoros\Response;
use Meritum\HttpTesting\TestResponse;
use PHPUnit\Framework\AssertionFailedError;
use Laminas\Diactoros\Response\JsonResponse;
use PHPUnit\Framework\Attributes\DataProvider;

final class TestResponseTest extends TestCase
{
    /**
     * @param array<array-key, mixed>        $body
     * @param array<string, string|string[]> $headers
     */
    private function response(int $status = 200, array $body = [], array $headers = []): TestResponse
    {
        return new TestResponse(new JsonResponse($body, $status, $headers));
    }

    public function test_assert_status_passes_when_matching(): void
    {
        $this->response(201)->assertStatus(201);

        $this->addToAssertionCount(1);
    }

    public function test_assert_status_fails_when_not_matching(): void
    {
        $this->expectException(AssertionFailedError::class);

        $this->response(200)->assertStatus(201);
    }

    /**
     * @return array<string, array{0: string, 1: int}>
     */
    public static function statusShortcutProvider(): array
    {
        return [
            'ok'                     => ['assertOk', 200],
            'created'                => ['assertCreated', 201],
            'accepted'               => ['assertAccepted', 202],
            'no content'             => ['assertNoContent', 204],
            'moved permanently'      => ['assertMovedPermanently', 301],
            'found'                  => ['assertFound', 302],
            'bad request'            => ['assertBadRequest', 400],
            'unauthorized'           => ['assertUnauthorized', 401],
            'forbidden'              => ['assertForbidden', 403],
            'not found'              => ['assertNotFound', 404],
            'method not allowed'     => ['assertMethodNotAllowed', 405],
            'not acceptable'         => ['assertNotAcceptable', 406],
            'request timeout'        => ['assertRequestTimeout', 408],
            'conflict'               => ['assertConflict', 409],
            'gone'                   => ['assertGone', 410],
            'unsupported media type' => ['assertUnsupportedMediaType', 415],
            'unprocessable content'  => ['assertUnprocessableContent', 422],
            'too many requests'      => ['assertTooManyRequests', 429],
            'internal server error'  => ['assertInternalServerError', 500],
            'bad gateway'            => ['assertBadGateway', 502],
            'service unavailable'    => ['assertServiceUnavailable', 503],
            'gateway timeout'        => ['assertGatewayTimeout', 504],
        ];
    }

    #[DataProvider('statusShortcutProvider')]
    public function test_status_shortcut_asserts_the_expected_status(string $method, int $status): void
    {
        $this->response($status)->{$method}();

        $this->addToAssertionCount(1);
    }

    public function test_assert_header_passes_when_matching(): void
    {
        $this->response(200, [], ['X-Test' => 'value'])->assertHeader('X-Test', 'value');

        $this->addToAssertionCount(1);
    }

    public function test_assert_header_fails_when_not_matching(): void
    {
        $this->expectException(AssertionFailedError::class);

        $this->response(200, [], ['X-Test' => 'value'])->assertHeader('X-Test', 'other');
    }

    public function test_assert_attribute_exists(): void
    {
        $this->response(200, ['data' => ['name' => 'test']])->assertAttributeExists('data.name');

        $this->addToAssertionCount(1);
    }

    public function test_assert_attribute_exists_fails_when_missing(): void
    {
        $this->expectException(AssertionFailedError::class);

        $this->response(200, ['data' => []])->assertAttributeExists('data.name');
    }

    public function test_assert_attribute_exists_fails_when_a_null_value_is_along_the_path(): void
    {
        $this->expectException(AssertionFailedError::class);

        $this->response(200, ['data' => null])->assertAttributeExists('data.name');
    }

    public function test_assert_attribute_equals_passes_when_matching(): void
    {
        $this->response(200, ['data' => ['name' => 'test']])->assertAttributeEquals('data.name', 'test');

        $this->addToAssertionCount(1);
    }

    public function test_assert_attribute_equals_fails_when_not_matching(): void
    {
        $this->expectException(AssertionFailedError::class);

        $this->response(200, ['data' => ['name' => 'test']])->assertAttributeEquals('data.name', 'other');
    }

    /**
     * @return array<string, array{0: mixed, 1: string}>
     */
    public static function typeProvider(): array
    {
        return [
            'string' => ['a string', 'string'],
            'int'    => [1, 'integer'],
            'float'  => [1.5, 'float'],
            'bool'   => [true, 'boolean'],
            'array'  => [['a'], 'array'],
            'null'   => [null, 'null'],
        ];
    }

    #[DataProvider('typeProvider')]
    public function test_assert_attribute_type(mixed $value, string $type): void
    {
        $this->response(200, ['data' => ['value' => $value]])->assertAttributeType('data.value', $type);

        $this->addToAssertionCount(1);
    }

    public function test_assert_attribute_type_fails_when_not_matching(): void
    {
        $this->expectException(AssertionFailedError::class);

        $this->response(200, ['data' => ['value' => 'a string']])->assertAttributeType('data.value', 'integer');
    }

    public function test_assert_body_equals(): void
    {
        $this->response(200, ['data' => ['name' => 'test']])
             ->assertBodyEquals(['data' => ['name' => 'test']]);

        $this->addToAssertionCount(1);
    }

    public function test_assert_body_equals_fails_when_not_matching(): void
    {
        $this->expectException(AssertionFailedError::class);

        $this->response(200, ['data' => ['name' => 'test']])
             ->assertBodyEquals(['data' => ['name' => 'other']]);
    }

    public function test_get_response_body_is_memoized(): void
    {
        $response = $this->response(200, ['data' => ['name' => 'test']]);

        $this->assertSame($response->getResponseBody(), $response->getResponseBody());
    }

    public function test_get_response_body_returns_an_empty_array_for_a_non_json_body(): void
    {
        $response = new TestResponse(new Response());

        $this->assertSame([], $response->getResponseBody());
    }

    public function test_get_response_returns_the_underlying_response(): void
    {
        $psrResponse = new Response();

        $response = new TestResponse($psrResponse);

        $this->assertSame($psrResponse, $response->getResponse());
    }

    public function test_assertions_are_chainable(): void
    {
        $result = $this->response(200, ['data' => ['name' => 'test']])
                        ->assertOk()
                        ->assertAttributeEquals('data.name', 'test');

        $this->assertInstanceOf(TestResponse::class, $result);
    }
}
