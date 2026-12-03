<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\DependencyInjection;

use InvalidArgumentException;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

use function dirname;
use function is_string;

final class StaticContentGeneratorExtension extends Extension
{
    /**
     * @param mixed[] $configs
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new PhpFileLoader($container, new FileLocator(dirname(__DIR__) . '/Resources/config'));

        $loader->load('static_content_generator.php');

        $configuration = $this->getConfiguration($configs, $container);

        if ($configuration instanceof ConfigurationInterface) {
            $config = $this->processConfiguration($configuration, $configs);

            $outputDirectory = $config['output_directory'] ?? null;

            if (!is_string($outputDirectory)) {
                throw new InvalidArgumentException('"static_content_generator.output_directory" must be a string.');
            }

            $container->setParameter('static_content_generator.output_directory', $outputDirectory);
        }
    }
}
