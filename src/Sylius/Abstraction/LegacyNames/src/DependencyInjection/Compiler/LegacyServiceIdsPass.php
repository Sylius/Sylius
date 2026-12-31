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
use Symfony\Component\DependencyInjection\Alias;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\Definition;

/**
 * Pairs the service ids named after a moved class with their former ids: when only one id of a pair exists,
 * the other one becomes an alias to it.
 *
 * - the new id only: the former id becomes a deprecated alias, as autowiring uses the type as written in the code,
 *   which class aliases do not resolve;
 * - the former id only, such as a service registered by an application with the former name:
 *   the new id becomes an alias, so that the services that use the new id find it;
 * - both, when the application overrides the former id: the new id follows the override,
 *   as both names designated the same service before the move.
 *
 * The decorations that target an id of a pair are applied to the service, and the bindings of a type to both of its names.
 * It runs twice: early, so that the other passes find the former ids, and late, to see what these passes registered.
 *
 * @internal
 */
final class LegacyServiceIdsPass implements CompilerPassInterface
{
    /** @var array<string, string> */
    private array $names = [];

    /** @var array<string, string> */
    private array $legacyNames = [];

    /** @var array<string, Alias> The aliases that this pass has created */
    private array $aliases = [];

    /** @var array<string, bool> */
    private array $decoratedIds = [];

    public function process(ContainerBuilder $container): void
    {
        $this->names = LegacyNames::all($container);
        $this->legacyNames = array_flip($this->names);

        // The services may have changed since the first run: only the aliases that have not been replaced are computed again
        foreach ($this->aliases as $id => $alias) {
            if ($container->hasAlias($id) && $container->getAlias($id) === $alias) {
                $container->removeAlias($id);
            }
        }
        $this->aliases = [];

        $this->decoratedIds = [];
        foreach ($container->getDefinitions() as $definition) {
            /** @var array{0: string}|null $decoratedService */
            $decoratedService = $definition->getDecoratedService();
            if (null !== $decoratedService) {
                $this->decoratedIds[$decoratedService[0]] = true;
            }
        }

        /** @var array<string, bool> $ids */
        $ids = [];
        foreach ($container->getDefinitions() as $id => $definition) {
            $ids[$id] = $definition->isPublic();
        }
        foreach ($container->getAliases() as $id => $alias) {
            $ids[$id] = $alias->isPublic();
        }

        foreach ($ids as $id => $public) {
            $newId = $this->getNewId($id);
            if (null !== $newId) {
                if (!$container->has($newId)) {
                    $this->setAlias($container, $newId, $id, $public);
                }

                continue;
            }

            $legacyId = $this->getLegacyId($id);
            if (null === $legacyId) {
                continue;
            }

            if (!$container->has($legacyId)) {
                LegacyNames::deprecate($this->setAlias($container, $legacyId, $id, $public), $id);
            } elseif ($this->getService($container, $id) !== $this->getService($container, $legacyId)) {
                // The application overrides the former id
                $container->setAlias($id, $legacyId)->setPublic($public);
            }
        }

        foreach ($container->getDefinitions() as $definition) {
            $this->decorateTheServiceId($container, $definition);
            $this->bindBothTypes($definition);
        }
    }

    /**
     * Decorating an alias only replaces this alias: the services that inject the other id of the pair would not get the decorator.
     */
    private function decorateTheServiceId(ContainerBuilder $container, Definition $definition): void
    {
        /** @var array{0: string, 1: string|null, 2: int, 3?: int}|null $decoratedService */
        $decoratedService = $definition->getDecoratedService();
        if (null === $decoratedService) {
            return;
        }

        $otherId = $this->getNewId($decoratedService[0]) ?? $this->getLegacyId($decoratedService[0]);
        if (null === $otherId || !$this->isAliasOf($container, $decoratedService[0], $otherId)) {
            return;
        }

        $definition->setDecoratedService(
            $otherId,
            $decoratedService[1],
            $decoratedService[2],
            $decoratedService[3] ?? ContainerInterface::EXCEPTION_ON_INVALID_REFERENCE,
        );
    }

    /**
     * The bindings match the types as written in the code, which class aliases do not resolve.
     */
    private function bindBothTypes(Definition $definition): void
    {
        $bindings = $definition->getBindings();
        $otherBindings = [];

        foreach ($bindings as $key => $binding) {
            $parts = explode(' ', $key, 2);
            $otherType = $this->getNewId($parts[0]) ?? $this->getLegacyId($parts[0]);
            if (null === $otherType) {
                continue;
            }

            $parts[0] = $otherType;
            // The same argument is shared, so that using one of the names is enough for the binding to be used
            $otherBindings[implode(' ', $parts)] = $binding;
        }

        if ([] !== $otherBindings) {
            $definition->setBindings($bindings + $otherBindings);
        }
    }

    /**
     * Autowiring an intersection type requires that the aliases of its types have the same direct target.
     * On the contrary, an alias has to lead to the other id of the pair when one of them is decorated, to get the decorator too.
     */
    private function setAlias(ContainerBuilder $container, string $id, string $otherId, bool $public): Alias
    {
        $isDecorated = isset($this->decoratedIds[$id]) || isset($this->decoratedIds[$otherId]);
        $target = !$isDecorated && $container->hasAlias($otherId) ? (string) $container->getAlias($otherId) : $otherId;

        return $this->aliases[$id] = $container->setAlias($id, $target)->setPublic($public);
    }

    private function isAliasOf(ContainerBuilder $container, string $id, string $target): bool
    {
        return $container->hasAlias($id) && $target === (string) $container->getAlias($id);
    }

    private function getNewId(string $legacyId): ?string
    {
        return $this->rename($legacyId, $this->names);
    }

    private function getLegacyId(string $id): ?string
    {
        return $this->rename($id, $this->legacyNames);
    }

    /**
     * Renames the class of an id, that may be followed by the name of an argument,
     * such as "Sylius\Resource\Factory\FactoryInterface $bookFactory".
     *
     * @param array<string, string> $names
     */
    private function rename(string $id, array $names): ?string
    {
        if (1 !== preg_match('/^(\.?)([^ ]+)( .+)?$/', $id, $matches) || !isset($names[$matches[2]])) {
            return null;
        }

        return $matches[1] . $names[$matches[2]] . ($matches[3] ?? '');
    }

    private function getService(ContainerBuilder $container, string $id): string
    {
        $seen = [];
        while ($container->hasAlias($id) && !isset($seen[$id])) {
            $seen[$id] = true;
            $id = (string) $container->getAlias($id);
        }

        return $id;
    }
}
