<?php

namespace Meritum\HttpTesting;

use PHPUnit\Framework\Assert;
use Psr\Http\Message\ResponseInterface;

final class TestResponse
{
    /**
     * @var array<array-key, mixed>|null
     */
    private ?array $parsedBody = null;

    public function __construct(private readonly ResponseInterface $response) {}

    public function assertStatus(int $status): self
    {
        $actual = $this->response->getStatusCode();

        Assert::assertEquals(
            $status,
            $actual,
            "Expected status [$status], got [$actual]"
        );

        return $this;
    }

    public function assertOk(): self
    {
        return $this->assertStatus(200);
    }

    public function assertCreated(): self
    {
        return $this->assertStatus(201);
    }

    public function assertAccepted(): self
    {
        return $this->assertStatus(202);
    }

    public function assertNoContent(): self
    {
        return $this->assertStatus(204);
    }

    public function assertMovedPermanently(): self
    {
        return $this->assertStatus(301);
    }

    public function assertFound(): self
    {
        return $this->assertStatus(302);
    }

    public function assertBadRequest(): self
    {
        return $this->assertStatus(400);
    }

    public function assertUnauthorized(): self
    {
        return $this->assertStatus(401);
    }

    public function assertForbidden(): self
    {
        return $this->assertStatus(403);
    }

    public function assertNotFound(): self
    {
        return $this->assertStatus(404);
    }

    public function assertMethodNotAllowed(): self
    {
        return $this->assertStatus(405);
    }

    public function assertNotAcceptable(): self
    {
        return $this->assertStatus(406);
    }

    public function assertRequestTimeout(): self
    {
        return $this->assertStatus(408);
    }

    public function assertConflict(): self
    {
        return $this->assertStatus(409);
    }

    public function assertGone(): self
    {
        return $this->assertStatus(410);
    }

    public function assertUnsupportedMediaType(): self
    {
        return $this->assertStatus(415);
    }

    public function assertUnprocessableContent(): self
    {
        return $this->assertStatus(422);
    }

    public function assertTooManyRequests(): self
    {
        return $this->assertStatus(429);
    }

    public function assertInternalServerError(): self
    {
        return $this->assertStatus(500);
    }

    public function assertBadGateway(): self
    {
        return $this->assertStatus(502);
    }

    public function assertServiceUnavailable(): self
    {
        return $this->assertStatus(503);
    }

    public function assertGatewayTimeout(): self
    {
        return $this->assertStatus(504);
    }

    public function assertHeader(string $name, string $value): self
    {
        $actual = $this->response->getHeaderLine($name);

        Assert::assertEquals(
            $value,
            $actual,
            "Failed asserting header [{$name}] has value [{$value}]"
        );

        return $this;
    }

    private function parseDotNotation(string $attribute): mixed
    {
        $data = $this->getResponseBody();

        foreach (explode('.', $attribute) as $part) {
            if (!is_array($data) || !array_key_exists($part, $data)) {
                Assert::fail("Attribute [{$attribute}] does not exist in the response");
            }

            $data = $data[$part];
        }

        return $data;
    }

    public function assertAttributeExists(string $attribute): self
    {
        $this->parseDotNotation($attribute);

        return $this;
    }

    public function assertAttributeEquals(string $attribute, mixed $value): self
    {
        $actual = $this->parseDotNotation($attribute);

        Assert::assertEquals(
            $value,
            $actual,
            "Failed asserting attribute [{$attribute}] equals the expected value"
        );

        return $this;
    }

    public function assertAttributeType(string $attribute, string $type): self
    {
        $t = gettype($this->parseDotNotation($attribute));

        $actual = match ($t) {
            'NULL'   => 'null',
            'double' => 'float',
            default  => $t
        };

        Assert::assertEquals(
            $type,
            $actual,
            "Failed asserting attribute [{$attribute}] is type [{$type}]"
        );

        return $this;
    }

    /**
     * @param array<array-key, mixed> $expected
     */
    public function assertBodyEquals(array $expected): self
    {
        Assert::assertEquals(
            $expected,
            $this->getResponseBody(),
            'Failed asserting the response body matches the expected value'
        );

        return $this;
    }

    /**
     * @return array<array-key, mixed>
     */
    public function getResponseBody(): array
    {
        if (null !== $this->parsedBody) {
            return $this->parsedBody;
        }

        $decoded = json_decode((string) $this->response->getBody(), true);

        return $this->parsedBody = is_array($decoded) ? $decoded : [];
    }

    public function getResponse(): ResponseInterface
    {
        return $this->response;
    }
}
