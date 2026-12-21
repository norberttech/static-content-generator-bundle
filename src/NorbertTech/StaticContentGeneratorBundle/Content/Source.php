<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Content;

use InvalidArgumentException;

use function array_keys;
use function is_array;
use function is_string;
use function json_decode;

final class Source
{
    private string $routerName;

    /**
     * @var array<string,string>
     */
    private array $parameters;

    /**
     * @param array<string, string> $parameters
     */
    public function __construct(string $routerName, array $parameters = [])
    {
        $this->routerName = $routerName;
        $this->parameters = $parameters;
    }

    /**
     * @param array{route_name: string, parameters: array<string, string> } $data
     */
    public static function hydrate(array $data): self
    {
        return new self($data['route_name'], $data['parameters']);
    }

    public static function fromJson(string $json): self
    {
        return self::fromDecodedJson(json_decode($json, true, 512, JSON_THROW_ON_ERROR));
    }

    private static function fromDecodedJson(mixed $data): self
    {
        if (!is_array($data) || !is_string($data['route_name'] ?? null) || !is_array($data['parameters'] ?? null)) {
            throw new InvalidArgumentException('Source JSON must contain "route_name" string and "parameters" map.');
        }

        $parameters = [];

        foreach (array_keys($data['parameters']) as $name) {
            if (!is_string($name) || !is_string($data['parameters'][$name])) {
                throw new InvalidArgumentException('Source "parameters" must be a map of strings.');
            }

            $parameters[$name] = $data['parameters'][$name];
        }

        return new self($data['route_name'], $parameters);
    }

    public function routerName(): string
    {
        return $this->routerName;
    }

    /**
     * @return array<string, string>
     */
    public function parameters(): array
    {
        return $this->parameters;
    }

    /**
     * @return array{route_name: string, parameters: array<string, string>}
     */
    public function serialize(): array
    {
        return [
            'route_name' => $this->routerName,
            'parameters' => $this->parameters,
        ];
    }
}
