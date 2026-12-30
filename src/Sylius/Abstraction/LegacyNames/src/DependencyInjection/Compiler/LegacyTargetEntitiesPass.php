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

use Sylius\Abstraction\LegacyNames\Doctrine\LegacyNamesDriver;
use Sylius\Abstraction\LegacyNames\LegacyNames;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;

/**
 * Resolves the former names of the interfaces and of the models in the associations, the queries and the repositories.
 *
 * @internal
 */
final class LegacyTargetEntitiesPass implements CompilerPassInterface
{
    private const LISTENER = 'doctrine.orm.listeners.resolve_target_entity';

    public function process(ContainerBuilder $container): void
    {
        if (!$container->has(self::LISTENER)) {
            return;
        }

        $listener = $container->findDefinition(self::LISTENER);

        /** @var array<string, array{0: string, 1: string, 2: array<string, mixed>}> $targetEntities */
        $targetEntities = [];
        foreach ($listener->getMethodCalls() as [$method, $arguments]) {
            if ('addResolveTargetEntity' === $method) {
                $name = ltrim($arguments[0], '\\');
                // The last call wins, whatever the name it uses
                unset($targetEntities[$name]);
                $targetEntities[$name] = $arguments;
            }
        }

        $models = [];
        foreach (LegacyNames::all($container) as $legacyName => $name) {
            if (str_contains($name, '\\Model\\') && class_exists($name)) {
                $models[$legacyName] = $name;
            }

            $lastCall = array_key_last(array_intersect_key($targetEntities, [$legacyName => true, $name => true]));

            if (null !== $lastCall) {
                [, $class, $mapping] = $targetEntities[$lastCall];
                $otherName = $lastCall === $name ? $legacyName : $name;
                if ($class !== ($targetEntities[$otherName][1] ?? null)) {
                    $listener->addMethodCall('addResolveTargetEntity', [$otherName, $class, $mapping]);
                }
            } elseif (isset($models[$legacyName])) {
                $listener->addMethodCall('addResolveTargetEntity', [$legacyName, $name, []]);
            }
        }

        $this->registerDrivers($container, $models);
    }

    /** @param array<string, string> $models */
    private function registerDrivers(ContainerBuilder $container, array $models): void
    {
        /** @var array<string, string> $entityManagers */
        $entityManagers = $container->hasParameter('doctrine.entity_managers') ? $container->getParameter('doctrine.entity_managers') : [];

        foreach (array_keys($entityManagers) as $entityManager) {
            $driverId = sprintf('doctrine.orm.%s_metadata_driver', $entityManager);
            if (!$container->has($driverId)) {
                continue;
            }

            $driver = new Definition(LegacyNamesDriver::class, [new Reference($driverId), $models]);
            foreach (array_keys($models) as $legacyName) {
                $container->findDefinition($driverId)->addMethodCall('addDriver', [$driver, $legacyName]);
            }
        }
    }
}
