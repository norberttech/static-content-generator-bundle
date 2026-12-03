<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Command;

use InvalidArgumentException;
use NorbertTech\StaticContentGeneratorBundle\Content\Content;
use NorbertTech\StaticContentGeneratorBundle\Content\Source;
use NorbertTech\StaticContentGeneratorBundle\Content\Transformer;
use NorbertTech\StaticContentGeneratorBundle\Content\Writer;
use NorbertTech\StaticContentGeneratorBundle\StaticContent;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\StreamableInputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

use function base64_decode;
use function fgets;
use function is_string;
use function trim;

final class DumpSourceCommand extends Command
{
    public const NAME = 'static-content-generator:dump:source';

    public const DUMPED_MARKER = '[static-content-generator:dumped]';

    private Transformer $generator;

    private Writer $writer;

    public function __construct(Transformer $generator, Writer $writer)
    {
        parent::__construct(self::NAME);
        $this->generator = $generator;
        $this->writer = $writer;
    }

    protected function configure(): void
    {
        $this
            ->setHidden(true)
            ->setDescription('Dump source into a static content')
            ->addArgument(
                'source',
                InputArgument::OPTIONAL,
                'Serialized and base64 encoded source content, when omitted sources are read line by line from STDIN',
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $generator = new StaticContent($this->generator, $this->writer);

        $onDumped = static function (Content $content) use ($output, $io): void {
            if ($output->isVerbose()) {
                $io->note('Generated content: ' . $content->path());
            }
        };

        if (is_string($input->getArgument('source'))) {
            $generator->dump(self::decode((new TypedInput($input))->stringArgument('source')), $onDumped);

            return 0;
        }

        $stream = $input instanceof StreamableInputInterface ? $input->getStream() : null;

        while (($line = fgets($stream ?? STDIN)) !== false) {
            if (trim($line) === '') {
                continue;
            }

            $generator->dump(self::decode(trim($line)), $onDumped);
            $output->writeln(self::DUMPED_MARKER, OutputInterface::OUTPUT_RAW | OutputInterface::VERBOSITY_QUIET);
        }

        return 0;
    }

    private static function decode(string $encodedSource): Source
    {
        $json = base64_decode($encodedSource, true);

        if ($json === false) {
            throw new InvalidArgumentException('Argument "source" must be a base64 encoded JSON.');
        }

        return Source::fromJson($json);
    }
}
