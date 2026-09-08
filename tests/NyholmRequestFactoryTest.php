<?php

declare(strict_types=1);

namespace TestCases;

use Lsr\Basic\NyholmRequestFactory;
use Nyholm\Psr7\Stream;
use PHPUnit\Framework\TestCase;

final class NyholmRequestFactoryTest extends TestCase
{
    public function test_parses_json_without_consuming_the_request_body(): void {
        $factory = new NyholmRequestFactory();
        $request = $factory->createServerRequest('POST', 'https://example.com/players')
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withBody(Stream::create('{"name":"Ada"}'));

        $parsed = $factory->fromPsrRequest($request);

        self::assertSame(['name' => 'Ada'], $parsed->getParsedBody());
        self::assertSame('{"name":"Ada"}', $parsed->getBody()->getContents());
    }
}
