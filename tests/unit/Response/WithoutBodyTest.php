<?php

declare(strict_types=1);

namespace ApiClients\Tests\Tools\OpenApiClient\Utils\Response;

use ApiClients\Tools\OpenApiClient\Utils\Response\Header;
use ApiClients\Tools\OpenApiClient\Utils\Response\WithoutBody;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use WyriHaximus\TestUtilities\TestCase;

use function bin2hex;
use function random_bytes;
use function random_int;

use const PHP_INT_MAX;
use const PHP_INT_MIN;

final class WithoutBodyTest extends TestCase
{
    /** @return iterable<string, array{int, array<Header>}> */
    public static function responseDataProvider(): iterable
    {
        yield 'no content, no headers' => [204, []];

        yield 'not modified, headers as generated clients pass them' => [
            304,
            [
                new Header('etag', '"33a64df551425fcc55e4d42a148795d9f25f89d4"'),
                new Header('last-modified', ''),
            ],
        ];

        yield 'keyed headers' => [201, ['location' => new Header('location', '/pets/1')]];
        yield 'zero code' => [0, []];
        yield 'fuzzy' => [random_int(PHP_INT_MIN, PHP_INT_MAX), [new Header(bin2hex(random_bytes(16)), bin2hex(random_bytes(16)))]];
    }

    /** @param array<Header> $headers */
    #[Test]
    #[DataProvider('responseDataProvider')]
    public function exposesCodeAndHeaders(int $code, array $headers): void
    {
        $response = new WithoutBody($code, $headers);

        self::assertSame($code, $response->code);
        self::assertSame($headers, $response->headers);
    }
}
