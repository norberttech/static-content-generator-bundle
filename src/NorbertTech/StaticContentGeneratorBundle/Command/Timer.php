<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Command;

use function microtime;
use function sprintf;

final class Timer
{
    private readonly float $start;

    public function __construct()
    {
        $this->start = microtime(true);
    }

    public function elapsedSeconds(): string
    {
        return sprintf('%.6f', microtime(true) - $this->start);
    }
}
