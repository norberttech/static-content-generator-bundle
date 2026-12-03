<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Command;

use function array_filter;
use function array_pop;
use function count;
use function explode;
use function trim;

final class DumpedMarkerReader
{
    private string $unfinishedLine = '';

    public function countMarkers(string $output): int
    {
        $lines = explode("\n", $this->unfinishedLine . $output);
        $this->unfinishedLine = array_pop($lines);

        return count(array_filter(
            $lines,
            static fn(string $line): bool => trim($line) === DumpSourceCommand::DUMPED_MARKER,
        ));
    }
}
