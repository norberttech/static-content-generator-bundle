<?php

declare(strict_types=1);

namespace NorbertTech\Calendar\Tests\Functional\Command;

use NorbertTech\StaticContentGeneratorBundle\Command\DumpSourceFailedException;
use NorbertTech\StaticContentGeneratorBundle\Command\DumpSourceWorkerPool;
use NorbertTech\StaticContentGeneratorBundle\Content\Source;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function array_map;
use function dirname;
use function file;
use function hrtime;
use function putenv;
use function sort;
use function sys_get_temp_dir;
use function tempnam;
use function unlink;

final class DumpSourceWorkerPoolTest extends TestCase
{
    private string $startLog;

    /**
     * @return iterable<string, array{int, list<string>, int}>
     */
    public static function pool_sizes(): iterable
    {
        yield 'fewer sources than workers' => [4, ['only'], 1];
        yield 'more sources than workers' => [2, ['first', 'second', 'third', 'fourth', 'fifth'], 2];
        yield 'no sources' => [2, [], 0];
    }

    public function setUp(): void
    {
        $this->startLog = (string) tempnam(sys_get_temp_dir(), 'scripted-worker');
        $_SERVER['SCRIPTED_WORKER_START_LOG'] = $this->startLog;
        putenv('SCRIPTED_WORKER_START_LOG=' . $this->startLog);
    }

    public function tearDown(): void
    {
        unset($_SERVER['SCRIPTED_WORKER_START_LOG']);
        putenv('SCRIPTED_WORKER_START_LOG');
        unlink($this->startLog);
    }

    public function test_every_source_is_dumped_once(): void
    {
        $dumped = self::dumpWithPool(2, ['first', 'second', 'third', 'fourth', 'fifth']);

        sort($dumped);

        static::assertSame(['fifth', 'first', 'fourth', 'second', 'third'], $dumped);
    }

    /**
     * @param list<string> $routes
     */
    #[DataProvider('pool_sizes')]
    public function test_pool_starts_one_worker_per_source_up_to_its_size(
        int $size,
        array $routes,
        int $expectedWorkers,
    ): void {
        self::dumpWithPool($size, $routes);

        static::assertCount($expectedWorkers, (array) file($this->startLog));
    }

    public function test_worker_finishing_while_others_still_dump_is_not_a_failure(): void
    {
        $dumped = self::dumpWithPool(2, ['slow', 'fast']);

        sort($dumped);

        static::assertSame(['fast', 'slow'], $dumped);
    }

    public function test_failure_names_the_route_and_carries_worker_error_output(): void
    {
        $this->expectException(DumpSourceFailedException::class);
        $this->expectExceptionMessage("Dumping route \"fail\" failed\nRendering \"fail\" failed on purpose");

        self::dumpWithPool(1, ['first', 'fail', 'never-dumped']);
    }

    public function test_worker_exiting_before_dumping_its_source_is_a_failure(): void
    {
        $this->expectException(DumpSourceFailedException::class);
        $this->expectExceptionMessage('Dumping route "quit" failed');

        self::dumpWithPool(1, ['quit']);
    }

    public function test_worker_crashing_between_sources_is_a_failure(): void
    {
        $this->expectException(DumpSourceFailedException::class);
        $this->expectExceptionMessage('Worker process stopped unexpectedly');

        self::dumpWithPool(2, ['crash-after-dump', 'slow']);
    }

    public function test_worker_failing_on_shutdown_is_a_failure(): void
    {
        $this->expectException(DumpSourceFailedException::class);
        $this->expectExceptionMessage('Worker process stopped unexpectedly');

        self::dumpWithPool(1, ['fail-on-exit']);
    }

    public function test_failure_stops_the_other_workers(): void
    {
        $start = hrtime(true);

        try {
            self::dumpWithPool(2, ['hang', 'fail']);
            static::fail('Expected the "fail" route to fail');
        } catch (DumpSourceFailedException) {
        }

        static::assertLessThan(10, (hrtime(true) - $start) / 1_000_000_000);
    }

    /**
     * @param list<string> $routes
     *
     * @return list<string>
     */
    private static function dumpWithPool(int $size, array $routes): array
    {
        $dumped = [];

        (new DumpSourceWorkerPool(dirname(__DIR__, 4) . '/fixtures/workers/scripted-worker', 'test', $size))->dump(
            array_map(static fn(string $route): Source => new Source($route), $routes),
            static function (Source $source) use (&$dumped): void {
                $dumped[] = $source->routerName();
            },
        );

        return $dumped;
    }
}
