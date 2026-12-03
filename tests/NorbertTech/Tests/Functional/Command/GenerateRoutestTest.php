<?php

declare(strict_types=1);

namespace NorbertTech\Calendar\Tests\Functional\Command;

use FixtureProject\Kernel;
use NorbertTech\StaticContentGeneratorBundle\Command\GenerateRoutesCommand;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;

use function dirname;
use function file_get_contents;

final class GenerateRoutestTest extends KernelTestCase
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

    public function test_generating_content_from_all_routes(): void
    {
        $commandTester = self::executeGenerateRoutes([]);

        static::assertStringContainsString('Static content generated', $commandTester->getDisplay());
        static::assertSame(0, $commandTester->getStatusCode());

        static::assertFileExists(self::outputDirectory() . '/index.html');
        static::assertFileExists(self::outputDirectory() . '/api.json');
        static::assertFileExists(self::outputDirectory() . '/named/route/index.html');
        static::assertFileExists(self::outputDirectory() . '/version/1.x/index.html');
        static::assertFileExists(self::outputDirectory() . '/parametrized/first-param/second-param/index.html');

        $index = file_get_contents(self::outputDirectory() . '/index.html');

        static::assertIsString($index);
        static::assertStringContainsString(
            self::stringParameter('router.request_context.scheme') . '://'
                . self::stringParameter('router.request_context.host'),
            $index,
        );
    }

    public function test_generating_content_with_more_workers_than_sources(): void
    {
        $commandTester = self::executeGenerateRoutes(['--parallel' => '3', '--filter-route' => ['index_html', 'api']]);

        static::assertStringContainsString('Static content generated', $commandTester->getDisplay());
        static::assertSame(0, $commandTester->getStatusCode());

        static::assertFileExists(self::outputDirectory() . '/index.html');
        static::assertFileExists(self::outputDirectory() . '/api.json');
        static::assertFileDoesNotExist(self::outputDirectory() . '/named/route/index.html');
    }

    public function test_generating_content_from_all_routes_in_parallel(): void
    {
        $commandTester = self::executeGenerateRoutes(['--parallel' => '2']);

        static::assertStringContainsString('Static content generated', $commandTester->getDisplay());
        static::assertSame(0, $commandTester->getStatusCode());

        static::assertFileExists(self::outputDirectory() . '/index.html');
        static::assertFileExists(self::outputDirectory() . '/api.json');
        static::assertFileExists(self::outputDirectory() . '/api.xml');
        static::assertFileExists(self::outputDirectory() . '/named/route/index.html');
        static::assertFileExists(self::outputDirectory() . '/version/1.x/index.html');
        static::assertFileExists(self::outputDirectory() . '/parametrized/first-param/second-param/index.html');
    }

    public function test_generation_fails_when_a_worker_fails(): void
    {
        $commandTester = self::executeGenerateRoutes([
            '--filter-route' => ['api'],
            '--cli' => dirname(__DIR__, 4) . '/fixtures/workers/failing-worker',
        ]);

        static::assertSame(1, $commandTester->getStatusCode());
        static::assertStringContainsString('Dumping route "api" failed', $commandTester->getDisplay());
        static::assertStringContainsString('Worker failed on purpose', $commandTester->getDisplay());
        static::assertStringNotContainsString('Static content generated', $commandTester->getDisplay());
    }

    public function test_rejecting_parallel_lower_than_one(): void
    {
        $commandTester = self::executeGenerateRoutes(['--parallel' => '0']);

        static::assertSame(1, $commandTester->getStatusCode());
        static::assertStringContainsString('Parallel option must be greater or equal 1', $commandTester->getDisplay());
    }

    public function test_generating_content_from_specific_route(): void
    {
        $commandTester = self::executeGenerateRoutes(['--filter-route' => ['index_html']]);

        static::assertStringContainsString('Static content generated', $commandTester->getDisplay());
        static::assertSame(0, $commandTester->getStatusCode());

        static::assertFileExists(self::outputDirectory() . '/index.html');
        static::assertFileDoesNotExist(self::outputDirectory() . '/api.json');
        static::assertFileDoesNotExist(self::outputDirectory() . '/named/route/index.html');
        static::assertFileDoesNotExist(self::outputDirectory() . '/parametrized/first-param/second-param/index.html');
    }

    public function test_generating_content_except_specific_route(): void
    {
        $commandTester = self::executeGenerateRoutes(['--exclude-route' => ['api']]);

        static::assertStringContainsString('Static content generated', $commandTester->getDisplay());
        static::assertSame(0, $commandTester->getStatusCode());

        static::assertFileExists(self::outputDirectory() . '/index.html');
        static::assertFileDoesNotExist(self::outputDirectory() . '/api.json');
        static::assertFileExists(self::outputDirectory() . '/api.xml');
        static::assertFileExists(self::outputDirectory() . '/named/route/index.html');
        static::assertFileExists(self::outputDirectory() . '/version/1.x/index.html');
        static::assertFileExists(self::outputDirectory() . '/parametrized/first-param/second-param/index.html');
    }

    public function test_generating_content_except_specific_route_prefix(): void
    {
        $commandTester = self::executeGenerateRoutes(['--exclude-route-prefix' => ['api']]);

        static::assertStringContainsString('Static content generated', $commandTester->getDisplay());
        static::assertSame(0, $commandTester->getStatusCode());

        static::assertFileExists(self::outputDirectory() . '/index.html');
        static::assertFileDoesNotExist(self::outputDirectory() . '/api.json');
        static::assertFileDoesNotExist(self::outputDirectory() . '/api.xml');
        static::assertFileExists(self::outputDirectory() . '/named/route/index.html');
        static::assertFileExists(self::outputDirectory() . '/version/1.x/index.html');
        static::assertFileExists(self::outputDirectory() . '/parametrized/first-param/second-param/index.html');
    }

    protected static function getKernelClass(): string
    {
        return Kernel::class;
    }

    /**
     * @param array<string, string|list<string>> $options
     */
    private static function executeGenerateRoutes(array $options): CommandTester
    {
        $kernel = self::bootKernel();

        $commandTester = new CommandTester((new Application($kernel))->find(GenerateRoutesCommand::NAME));
        $commandTester->execute(['--cli' => $kernel->getProjectDir() . '/bin/console', ...$options]);

        return $commandTester;
    }

    private static function outputDirectory(): string
    {
        return self::stringParameter('static_content_generator.output_directory');
    }

    private static function stringParameter(string $name): string
    {
        $value = self::getContainer()->getParameter($name);

        static::assertIsString($value);

        return $value;
    }
}
