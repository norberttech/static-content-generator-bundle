<?php

declare(strict_types=1);

namespace NorbertTech\Calendar\Tests\Functional\Command;

use FixtureProject\Kernel;
use NorbertTech\StaticContentGeneratorBundle\Command\DumpSourceCommand;
use NorbertTech\StaticContentGeneratorBundle\Content\Source;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;

use function base64_encode;
use function json_encode;
use function substr_count;

final class DumpSourceCommandTest extends KernelTestCase
{
    public function setUp(): void
    {
        self::bootKernel();

        (new Filesystem())->remove(self::outputDirectory());
    }

    public function tearDown(): void
    {
        self::bootKernel();

        (new Filesystem())->remove(self::outputDirectory());
    }

    public function test_command_is_hidden(): void
    {
        static::assertTrue(
            (new Application(self::bootKernel()))
                ->find(DumpSourceCommand::NAME)
                ->isHidden(),
        );
    }

    public function test_dumping_only_the_source_given_as_argument(): void
    {
        $commandTester = self::commandTester();
        $commandTester->setInputs([self::encode(new Source('named_route'))]);
        $commandTester->execute(['source' => self::encode(new Source('api'))]);

        static::assertSame(0, $commandTester->getStatusCode());
        static::assertFileExists(self::outputDirectory() . '/api.json');
        static::assertFileDoesNotExist(self::outputDirectory() . '/named/route/index.html');
        static::assertStringNotContainsString(DumpSourceCommand::DUMPED_MARKER, $commandTester->getDisplay());
    }

    public function test_verbose_output_names_generated_content(): void
    {
        $commandTester = self::commandTester();
        $commandTester->execute(['source' => self::encode(new Source('api'))], [
            'verbosity' => OutputInterface::VERBOSITY_VERBOSE,
        ]);

        static::assertStringContainsString('Generated content: /api.json', $commandTester->getDisplay());
    }

    public function test_default_output_does_not_name_generated_content(): void
    {
        $commandTester = self::commandTester();
        $commandTester->execute(['source' => self::encode(new Source('api'))]);

        static::assertStringNotContainsString('Generated content', $commandTester->getDisplay());
    }

    public function test_dumping_sources_read_from_input_stream(): void
    {
        $commandTester = self::commandTester();
        $commandTester->setInputs([self::encode(new Source('api')), '', self::encode(new Source('named_route'))]);
        $commandTester->execute([]);

        static::assertSame(0, $commandTester->getStatusCode());
        static::assertFileExists(self::outputDirectory() . '/api.json');
        static::assertFileExists(self::outputDirectory() . '/named/route/index.html');
        static::assertSame(2, substr_count($commandTester->getDisplay(), DumpSourceCommand::DUMPED_MARKER . "\n"));
    }

    public function test_marker_is_written_even_when_quiet(): void
    {
        $commandTester = self::commandTester();
        $commandTester->setInputs([self::encode(new Source('api'))]);
        $commandTester->execute([], ['verbosity' => OutputInterface::VERBOSITY_QUIET]);

        static::assertSame(1, substr_count($commandTester->getDisplay(), DumpSourceCommand::DUMPED_MARKER));
    }

    public function test_rejecting_source_that_is_not_base64(): void
    {
        $this->expectExceptionMessage('Argument "source" must be a base64 encoded JSON.');

        self::commandTester()->execute(['source' => '%%%']);
    }

    protected static function getKernelClass(): string
    {
        return Kernel::class;
    }

    private static function commandTester(): CommandTester
    {
        return new CommandTester((new Application(self::bootKernel()))->find(DumpSourceCommand::NAME));
    }

    private static function encode(Source $source): string
    {
        return base64_encode(json_encode($source->serialize(), JSON_THROW_ON_ERROR));
    }

    private static function outputDirectory(): string
    {
        $value = self::getContainer()->getParameter('static_content_generator.output_directory');

        static::assertIsString($value);

        return $value;
    }
}
