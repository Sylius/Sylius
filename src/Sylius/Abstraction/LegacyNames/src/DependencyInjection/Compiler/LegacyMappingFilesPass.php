<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Abstraction\LegacyNames\Serializer\LegacyNamesLoader;
use Sylius\Abstraction\LegacyNames\Validator\LegacyNamesXmlFileLoader;
use Sylius\Abstraction\LegacyNames\Validator\LegacyNamesYamlFileLoader;
use Symfony\Component\Config\Resource\FileResource;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\Serializer\Mapping\Loader\XmlFileLoader;
use Symfony\Component\Serializer\Mapping\Loader\YamlFileLoader;

/**
 * Applies the validation and serialization files that configure the former names of the classes.
 *
 * @internal
 */
final class LegacyMappingFilesPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        $this->processValidation($container);
        $this->processSerialization($container);
    }

    private function processValidation(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition('validator.builder')) {
            return;
        }

        $builder = $container->getDefinition('validator.builder');
        foreach ($builder->getMethodCalls() as [$method, $arguments]) {
            $loader = match ($method) {
                'addXmlMapping', 'addXmlMappings' => LegacyNamesXmlFileLoader::class,
                'addYamlMapping', 'addYamlMappings' => LegacyNamesYamlFileLoader::class,
                default => null,
            };

            if (null === $loader) {
                continue;
            }

            /** @var string $file */
            foreach ((array) $arguments[0] as $file) {
                $legacyNames = $this->findLegacyNames($container, $file);
                if ([] !== $legacyNames) {
                    $builder->addMethodCall('addLoader', [new Definition($loader, [$file, $legacyNames])]);
                }
            }
        }
    }

    private function processSerialization(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition('serializer.mapping.chain_loader')) {
            return;
        }

        $chainLoader = $container->getDefinition('serializer.mapping.chain_loader');
        /** @var array<int, mixed> $loaders */
        $loaders = $chainLoader->getArgument(0);
        foreach ($loaders as $loader) {
            if (!$loader instanceof Definition || !in_array($loader->getClass(), [XmlFileLoader::class, YamlFileLoader::class], true)) {
                continue;
            }

            /** @var string $file */
            $file = $loader->getArgument(0);
            $legacyNames = $this->findLegacyNames($container, $file);
            if ([] !== $legacyNames) {
                $loaders[] = new Definition(LegacyNamesLoader::class, [$loader, $legacyNames]);
            }
        }

        $chainLoader->replaceArgument(0, $loaders);

        // The warmer has its own copy of the loaders, and the application uses the metadata that it caches
        if ($container->hasDefinition('serializer.mapping.cache_warmer')) {
            $container->getDefinition('serializer.mapping.cache_warmer')->replaceArgument(0, $loaders);
        }
    }

    /** @return array<string, string> The former names that the file contains, indexed by the new ones */
    private function findLegacyNames(ContainerBuilder $container, string $file): array
    {
        /** @var string $file */
        $file = $container->getParameterBag()->resolveValue($file);
        if (!is_file($file)) {
            return [];
        }

        $container->addResource(new FileResource($file));
        $content = str_replace('\\\\', '\\', (string) file_get_contents($file));

        return array_flip(array_filter(
            LegacyNames::all($container),
            static fn (string $legacyName): bool => str_contains($content, $legacyName),
            \ARRAY_FILTER_USE_KEY,
        ));
    }
}
