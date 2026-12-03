<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Command;

use NorbertTech\StaticContentGeneratorBundle\Content\Source;
use SplQueue;

use function count;
use function min;
use function usleep;

final class DumpSourceWorkerPool
{
    private const IDLE_POLL_MICROSECONDS = 1000;

    public function __construct(
        private readonly string $cli,
        private readonly string $env,
        private readonly int $size,
    ) {}

    /**
     * Workers still running when a dump fails are stopped by Process::__destruct().
     *
     * @param list<Source> $sources
     * @param callable(Source): void $onDumped
     *
     * @throws DumpSourceFailedException
     */
    public function dump(array $sources, callable $onDumped): void
    {
        $pending = new SplQueue();

        foreach ($sources as $source) {
            $pending->enqueue($source);
        }

        $workers = [];

        for ($started = 0; $started < min($this->size, count($sources)); $started++) {
            $workers[] = new DumpSourceWorker($this->cli, $this->env);
        }

        foreach ($workers as $worker) {
            self::sendNextOrFinish($worker, $pending);
        }

        $remaining = count($sources);

        while ($remaining > 0) {
            $dumped = self::pollWorkers($workers, $pending, $onDumped);
            $remaining -= $dumped;

            /** @infection-ignore-all */
            if ($dumped === 0) {
                usleep(self::IDLE_POLL_MICROSECONDS);
            }
        }

        foreach ($workers as $worker) {
            $worker->waitUntilFinished();

            if ($worker->hasStoppedUnexpectedly()) {
                throw $worker->failure();
            }
        }
    }

    /**
     * @param list<DumpSourceWorker> $workers
     * @param SplQueue<Source> $pending
     * @param callable(Source): void $onDumped
     */
    private static function pollWorkers(array $workers, SplQueue $pending, callable $onDumped): int
    {
        $dumped = 0;

        foreach ($workers as $worker) {
            $source = $worker->takeDumped();

            if ($source !== null) {
                $onDumped($source);
                $dumped++;
                self::sendNextOrFinish($worker, $pending);
            }

            if ($worker->hasStoppedUnexpectedly()) {
                throw $worker->failure();
            }
        }

        return $dumped;
    }

    /**
     * @param SplQueue<Source> $pending
     */
    private static function sendNextOrFinish(DumpSourceWorker $worker, SplQueue $pending): void
    {
        if ($pending->isEmpty()) {
            $worker->finish();

            return;
        }

        $worker->send($pending->dequeue());
    }
}
