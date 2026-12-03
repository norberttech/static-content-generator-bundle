<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Command;

use NorbertTech\StaticContentGeneratorBundle\Content\SourceProvider;
use NorbertTech\StaticContentGeneratorBundle\Content\SourceProviderFilter\ChainFilter;
use NorbertTech\StaticContentGeneratorBundle\Content\SourceProviderFilter\RoutesWithNameFilter;
use NorbertTech\StaticContentGeneratorBundle\Content\SourceProviderFilter\RoutesWithNamePrefixFilter;
use NorbertTech\StaticContentGeneratorBundle\Content\SourceProviderFilter\RoutesWithoutNameFilter;
use NorbertTech\StaticContentGeneratorBundle\Content\SourceProviderFilter\RoutesWithoutNamePrefixFilter;
use NorbertTech\StaticContentGeneratorBundle\Content\Writer;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

use function array_values;
use function count;
use function sprintf;

class GenerateRoutesCommand extends Command
{
    public const NAME = 'static-content-generator:generate:routes';

    private SourceProvider $sourceProvider;

    private Writer $writer;

    public function __construct(SourceProvider $sourceProvider, Writer $writer)
    {
        parent::__construct(self::NAME);
        $this->sourceProvider = $sourceProvider;
        $this->writer = $writer;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Transform routes into static content and dump them into the output location')
            ->addOption(
                'clean',
                null,
                InputOption::VALUE_OPTIONAL,
                'Cleanup output location before dumping new content',
                false,
            )
            ->addOption(
                'filter-route',
                'r',
                InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY,
                'Filter out all routes except those with given name',
            )
            ->addOption(
                'filter-route-prefix',
                'rp',
                InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY,
                'Filter out all routes except those with given name prefix',
            )
            ->addOption(
                'exclude-route',
                'ex',
                InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY,
                'Exclude routes with given name',
            )
            ->addOption(
                'exclude-route-prefix',
                'exp',
                InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY,
                'Exclude routes that starts with given name prefix',
            )
            ->addOption(
                'parallel',
                'p',
                InputOption::VALUE_OPTIONAL,
                'How many worker processes dump sources in parallel',
                '1',
            )
            ->addOption(
                'cli',
                'c',
                InputOption::VALUE_OPTIONAL,
                'Path to Symfony CLI application entry',
                $_SERVER['SCRIPT_NAME'],
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Generate routes static content');

        $clean = $input->getOption('clean') !== false;

        if ($clean) {
            if ($output->isVerbose()) {
                $io->note('Cleaning output location...');
            }

            $this->writer->clean();
        }

        $typedInput = new TypedInput($input);

        $sourcesFilter = new ChainFilter(new RoutesWithoutNamePrefixFilter(['_']));

        $filterRoutes = $typedInput->stringListOption('filter-route');

        if (count($filterRoutes)) {
            $sourcesFilter->addFilter(new RoutesWithNameFilter($filterRoutes));
        }

        $filterRoutePrefixes = $typedInput->stringListOption('filter-route-prefix');

        if (count($filterRoutePrefixes)) {
            $sourcesFilter->addFilter(new RoutesWithNamePrefixFilter($filterRoutePrefixes));
        }

        $excludeRoutes = $typedInput->stringListOption('exclude-route');

        if (count($excludeRoutes)) {
            $sourcesFilter->addFilter(new RoutesWithoutNameFilter($excludeRoutes));
        }

        $excludeRoutePrefixes = $typedInput->stringListOption('exclude-route-prefix');

        if (count($excludeRoutePrefixes)) {
            $sourcesFilter->addFilter(new RoutesWithoutNamePrefixFilter($excludeRoutePrefixes));
        }

        $parallel = $typedInput->integerOption('parallel');

        if ($parallel <= 0) {
            $io->error('Parallel option must be greater or equal 1');

            return 1;
        }

        $sources = $sourcesFilter->filter($this->sourceProvider->all());

        if (!count($sources)) {
            $io->note('There are no sources that could be transformed into static content');

            return 0;
        }

        $progress = $io->createProgressBar(count($sources));

        $timer = new Timer();

        $cli = $typedInput->stringOption('cli');
        $env = $typedInput->stringOption('env');

        if ($io->isVerbose()) {
            $io->note(sprintf('Dumping %d sources with up to %d worker processes', count($sources), $parallel));
        }

        try {
            $advanceProgress = static function () use ($progress): void {
                $progress->advance();
            };

            (new DumpSourceWorkerPool($cli, $env, $parallel))->dump(array_values($sources), $advanceProgress);
        } catch (DumpSourceFailedException $exception) {
            $io->error($exception->getMessage());

            return 1;
        }

        $progress->finish();

        $io->newLine(2);

        $io->success('Static content generated');
        $io->writeln(sprintf('Generation time: %s seconds', $timer->elapsedSeconds()));

        return 0;
    }
}
