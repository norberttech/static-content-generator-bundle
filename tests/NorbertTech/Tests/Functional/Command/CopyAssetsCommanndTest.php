<?php

declare(strict_types=1);

namespace NorbertTech\Calendar\Tests\Functional\Command;

use FixtureProject\Kernel;
use NorbertTech\StaticContentGeneratorBundle\Command\CopyAssetsCommand;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;

final class CopyAssetsCommanndTest extends KernelTestCase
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

    public function test_copy_assets(): void
    {
        $application = new Application(self::bootKernel());

        $command = $application->find(CopyAssetsCommand::NAME);
        $commandTester = new CommandTester($command);
        $commandTester->execute([]);

        static::assertStringContainsString('Assets copied', $commandTester->getDisplay());
        static::assertSame(0, $commandTester->getStatusCode());

        static::assertFileExists(self::outputDirectory() . '/assets/js/scripts.js');
        static::assertFileExists(self::outputDirectory() . '/assets/js/scripts.min.js');
        static::assertFileExists(self::outputDirectory() . '/assets/css/style.css');
        static::assertFileExists(self::outputDirectory() . '/assets/CNAME');
    }

    protected static function getKernelClass(): string
    {
        return Kernel::class;
    }

    private static function outputDirectory(): string
    {
        $outputDirectory = self::getContainer()->getParameter('static_content_generator.output_directory');

        static::assertIsString($outputDirectory);

        return $outputDirectory;
    }
}
