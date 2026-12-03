<?php

declare(strict_types=1);

namespace NorbertTech\Calendar\Tests\Unit\Content;

use InvalidArgumentException;
use JsonException;
use NorbertTech\StaticContentGeneratorBundle\Content\Source;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function json_encode;

final class SourceTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function invalid_json_shapes(): iterable
    {
        yield 'not an object' => ['"route"'];
        yield 'missing route name' => ['{"parameters": {}}'];
        yield 'route name not a string' => ['{"route_name": 1, "parameters": {}}'];
        yield 'missing parameters' => ['{"route_name": "route"}'];
        yield 'parameters not a map' => ['{"route_name": "route", "parameters": "value"}'];
        yield 'parameter value not a string' => ['{"route_name": "route", "parameters": {"id": 1}}'];
        yield 'parameter name not a string' => ['{"route_name": "route", "parameters": ["value"]}'];
    }

    public function test_round_trip_through_json(): void
    {
        $source = new Source('parametrized', ['first' => 'first-param', 'second' => 'second-param']);

        static::assertEquals($source, Source::fromJson(json_encode($source->serialize(), JSON_THROW_ON_ERROR)));
    }

    #[DataProvider('invalid_json_shapes')]
    public function test_rejects_invalid_json_shape(string $json): void
    {
        $this->expectException(InvalidArgumentException::class);

        Source::fromJson($json);
    }

    public function test_rejects_malformed_json(): void
    {
        $this->expectException(JsonException::class);

        Source::fromJson('{route_name');
    }
}
