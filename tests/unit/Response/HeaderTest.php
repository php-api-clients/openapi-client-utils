<?php

declare(strict_types=1);

namespace ApiClients\Tests\Tools\OpenApiClient\Utils\Response;

use ApiClients\Tools\OpenApiClient\Utils\Response\Header;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use stdClass;
use WyriHaximus\TestUtilities\TestCase;

use function bin2hex;
use function random_bytes;
use function random_int;

use const PHP_INT_MAX;
use const PHP_INT_MIN;

final class HeaderTest extends TestCase
{
    /** @return iterable<string, array{string, mixed}> */
    public static function headerDataProvider(): iterable
    {
        yield 'header line, as generated clients pass it' => ['etag', '"33a64df551425fcc55e4d42a148795d9f25f89d4"'];
        yield 'missing header, empty header line' => ['last-modified', ''];
        yield 'empty name' => ['', 'value'];
        yield 'unicode' => ['x-ünïcödé', '✓ 𝔘'];
        yield 'list value' => ['set-cookie', ['a=1', 'b=2']];
        yield 'null value' => ['x-optional', null];
        yield 'object value' => ['x-object', new stdClass()];
        yield 'fuzzy' => [bin2hex(random_bytes(16)), random_int(PHP_INT_MIN, PHP_INT_MAX)];
    }

    #[Test]
    #[DataProvider('headerDataProvider')]
    public function exposesNameAndValue(string $name, mixed $value): void
    {
        $header = new Header($name, $value);

        self::assertSame($name, $header->name);
        self::assertSame($value, $header->value);
    }
}
