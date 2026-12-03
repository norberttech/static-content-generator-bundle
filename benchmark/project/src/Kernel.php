<?php

declare(strict_types=1);

namespace BenchmarkProject;

use BenchmarkProject\Source\PagesSourceProvider;
use NorbertTech\StaticContentGeneratorBundle\StaticContentGeneratorBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

use function dirname;

final class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        yield new StaticContentGeneratorBundle();
    }

    public function getProjectDir(): string
    {
        return dirname(__DIR__);
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'benchmark',
            'http_method_override' => false,
            'php_errors' => ['log' => true],
        ]);
        $container->extension('twig', ['default_path' => '%kernel.project_dir%/templates']);
        $container->extension('static_content_generator', [
            'output_directory' => '%kernel.project_dir%/var/build',
        ]);

        $container
            ->parameters()
            ->set('router.request_context.scheme', 'https')
            ->set('router.request_context.host', 'benchmark.wip')
            ->set('benchmark.pages', '%env(int:default:benchmark.default_pages:BENCHMARK_PAGES)%')
            ->set('benchmark.default_pages', 400);

        $services = $container->services()->defaults()->autowire()->autoconfigure();
        $services->load('BenchmarkProject\\Controller\\', __DIR__ . '/Controller')->tag('controller.service_arguments');
        $services->set(PagesSourceProvider::class)->arg('$pages', '%benchmark.pages%')->tag(
            'static_content_generator.source_provider',
        );
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import(__DIR__ . '/Controller', 'attribute');
    }
}
