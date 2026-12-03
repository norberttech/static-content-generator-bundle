<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Command;

use NorbertTech\StaticContentGeneratorBundle\Content\Source;
use RuntimeException;

use function sprintf;
use function trim;

final class DumpSourceFailedException extends RuntimeException
{
    public static function inWorker(?Source $source, string $errorOutput): self
    {
        $reason = $source === null
            ? 'Worker process stopped unexpectedly'
            : sprintf('Dumping route "%s" failed', $source->routerName());

        return new self(trim($reason . "\n" . trim($errorOutput)));
    }
}
