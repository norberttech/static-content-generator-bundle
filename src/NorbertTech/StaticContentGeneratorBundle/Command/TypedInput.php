<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Command;

use InvalidArgumentException;
use Symfony\Component\Console\Input\InputInterface;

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
        $value = $this->input->getArgument($name);

        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf('Argument "%s" must be a string.', $name));
        }

        return $value;
    }

    public function stringOption(string $name): string
    {
        $value = $this->input->getOption($name);

        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf('Option "%s" must be a string.', $name));
        }

        return $value;
    }

    public function integerOption(string $name): int
    {
        $value = $this->input->getOption($name);

        if (!is_numeric($value)) {
            throw new InvalidArgumentException(sprintf('Option "%s" must be an integer.', $name));
        }

        return (int) $value;
    }

    /**
     * @return list<string>
     */
    public function stringListOption(string $name): array
    {
        $values = $this->input->getOption($name);

        if (!is_array($values)) {
            throw new InvalidArgumentException(sprintf('Option "%s" must be a list of strings.', $name));
        }

        $strings = [];

        foreach ($values as $value) {
            if (!is_string($value)) {
                throw new InvalidArgumentException(sprintf('Option "%s" must be a list of strings.', $name));
            }

            $strings[] = $value;
        }

        return $strings;
    }
}
