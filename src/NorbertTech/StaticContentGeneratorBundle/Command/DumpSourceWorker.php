<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Command;

use NorbertTech\StaticContentGeneratorBundle\Content\Source;
use Symfony\Component\Process\InputStream;
use Symfony\Component\Process\Process;

use function base64_encode;
use function json_encode;

final class DumpSourceWorker
{
    private readonly Process $process;

    private readonly InputStream $input;

    private readonly DumpedMarkerReader $markers;

    private ?Source $inProgress = null;

    public function __construct(string $cli, string $env)
    {
        $this->input = new InputStream();
        $this->markers = new DumpedMarkerReader();
        $this->process = new Process([$cli, DumpSourceCommand::NAME, '--env=' . $env], timeout: null);
        $this->process->setInput($this->input);
        $this->process->start();
    }

    public function send(Source $source): void
    {
        $this->inProgress = $source;
        $this->input->write(base64_encode(json_encode($source->serialize(), JSON_THROW_ON_ERROR)) . "\n");
    }

    public function takeDumped(): ?Source
    {
        if ($this->markers->countMarkers($this->process->getIncrementalOutput()) === 0) {
            return null;
        }

        $dumped = $this->inProgress;
        $this->inProgress = null;

        return $dumped;
    }

    public function hasStoppedUnexpectedly(): bool
    {
        if ($this->process->isRunning()) {
            return false;
        }

        return $this->process->getExitCode() !== 0 || $this->inProgress !== null;
    }

    public function failure(): DumpSourceFailedException
    {
        return DumpSourceFailedException::inWorker($this->inProgress, $this->process->getErrorOutput());
    }

    public function finish(): void
    {
        $this->input->close();
    }

    public function waitUntilFinished(): void
    {
        $this->process->wait();
    }
}
