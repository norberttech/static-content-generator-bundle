<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Command;

use InvalidArgumentException;
use Symfony\Component\Console\Input\InputInterface;

use function array_map;
use function array_values;
use function is_array;
use function is_numeric;
use function is_string;
use function sprintf;

final class TypedInput
{
    public function __construct(
        private readonly InputInterface $input,
    ) {}

    public function stringArgument(string $name): string
    {
        return self::string($this->input->getArgument($name), sprintf('Argument "%s" must be a string.', $name));
    }

    public function stringOption(string $name): string
    {
        return self::string($this->input->getOption($name), sprintf('Option "%s" must be a string.', $name));
    }

    public function integerOption(string $name): int
    {
        return self::integer($this->input->getOption($name), sprintf('Option "%s" must be an integer.', $name));
    }

    /**
     * @return list<string>
     */
    public function stringListOption(string $name): array
    {
        return self::stringList(
            $this->input->getOption($name),
            sprintf('Option "%s" must be a list of strings.', $name),
        );
    }

    private static function string(mixed $value, string $error): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException($error);
        }

        return $value;
    }

    private static function integer(mixed $value, string $error): int
    {
        if (!is_numeric($value)) {
            throw new InvalidArgumentException($error);
        }

        return (int) $value;
    }

    /**
     * @return list<string>
     */
    private static function stringList(mixed $values, string $error): array
    {
        if (!is_array($values)) {
            throw new InvalidArgumentException($error);
        }

        return array_values(array_map(static fn(mixed $value): string => self::string($value, $error), $values));
    }
}
