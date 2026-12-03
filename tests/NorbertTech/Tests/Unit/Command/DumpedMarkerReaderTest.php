<?php

declare(strict_types=1);

namespace NorbertTech\Calendar\Tests\Unit\Command;

use NorbertTech\StaticContentGeneratorBundle\Command\DumpedMarkerReader;
use NorbertTech\StaticContentGeneratorBundle\Command\DumpSourceCommand;
use PHPUnit\Framework\TestCase;

final class DumpedMarkerReaderTest extends TestCase
{
    public function test_counting_markers_in_complete_lines(): void
    {
        $reader = new DumpedMarkerReader();

        static::assertSame(
            2,
            $reader->countMarkers(
                DumpSourceCommand::DUMPED_MARKER . "\nother output\n" . DumpSourceCommand::DUMPED_MARKER . "\n",
            ),
        );
    }

    public function test_ignoring_output_without_markers(): void
    {
        static::assertSame(0, (new DumpedMarkerReader())->countMarkers("other output\n\n"));
    }

    public function test_counting_marker_split_across_reads(): void
    {
        $reader = new DumpedMarkerReader();

        static::assertSame(0, $reader->countMarkers('other output' . "\n" . '[static-content-'));
        static::assertSame(0, $reader->countMarkers('generator:dumped]'));
        static::assertSame(1, $reader->countMarkers("\n"));
        static::assertSame(0, $reader->countMarkers(''));
    }

    public function test_marker_is_counted_only_once_line_is_complete(): void
    {
        $reader = new DumpedMarkerReader();

        static::assertSame(0, $reader->countMarkers(DumpSourceCommand::DUMPED_MARKER));
        static::assertSame(1, $reader->countMarkers("\r\n"));
    }

    public function test_marker_inside_other_text_is_not_counted(): void
    {
        static::assertSame(
            0,
            (new DumpedMarkerReader())->countMarkers('prefix ' . DumpSourceCommand::DUMPED_MARKER . "\n"),
        );
    }
}
