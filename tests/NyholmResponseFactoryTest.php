<?php

declare(strict_types=1);

namespace TestCases;

use JsonException;
use Lsr\Basic\NyholmResponseFactory;
use PHPUnit\Framework\TestCase;

final class NyholmResponseFactoryTest extends TestCase
{
    public function test_json_response_overrides_conflicting_content_type(): void {
        $response = new NyholmResponseFactory()->createJsonResponse(
            ['message' => 'Příliš žluťoučký kůň'],
            headers: ['Content-Type' => 'text/plain'],
        );

        self::assertSame('application/json', $response->getHeaderLine('Content-Type'));
        self::assertSame(
            ['message' => 'Příliš žluťoučký kůň'],
            json_decode((string) $response->getBody(), true, flags: JSON_THROW_ON_ERROR),
        );
    }

    public function test_invalid_utf8_throws_instead_of_returning_an_empty_response(): void {
        $this->expectException(JsonException::class);
        $this->expectExceptionCode(JSON_ERROR_UTF8);

        new NyholmResponseFactory()->createJsonResponse(['message' => "\xB1\x31"]);
    }
}
