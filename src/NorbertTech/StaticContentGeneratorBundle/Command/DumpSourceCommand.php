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
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

use function base64_decode;

final class DumpSourceCommand extends Command
{
    public const NAME = 'static-content-generator:dump:source';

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
            ->addArgument('source', InputArgument::REQUIRED, 'Serialized and base64 encoded sourcex content');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $generator = new StaticContent($this->generator, $this->writer);

        $json = base64_decode((new TypedInput($input))->stringArgument('source'), true);

        if ($json === false) {
            throw new InvalidArgumentException('Argument "source" must be a base64 encoded JSON.');
        }

        $generator->dump(Source::fromJson($json), function (Content $content) use ($output, $io): void {
            if ($output->isVerbose()) {
                $io->note('Generated content: ' . $content->path());
            }
        });

        return 0;
    }
}
