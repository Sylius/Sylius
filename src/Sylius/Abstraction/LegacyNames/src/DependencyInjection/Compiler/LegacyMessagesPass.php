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
use Symfony\Component\DependencyInjection\Argument\IteratorArgument;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Calls the listeners of the former events, and the handlers that declare several messages with former names, and routes these messages.
 *
 * @internal
 */
final class LegacyMessagesPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        $names = LegacyNames::all($container);

        /** @var array<string, string> $eventAliases */
        $eventAliases = $container->hasParameter('event_dispatcher.event_aliases') ? $container->getParameter('event_dispatcher.event_aliases') : [];
        $container->setParameter('event_dispatcher.event_aliases', $eventAliases + $names);

        if ($container->hasDefinition('messenger.senders_locator')) {
            $locator = $container->getDefinition('messenger.senders_locator');
            /** @var array<string, array<string>> $senders */
            $senders = $locator->getArgument(0);
            // Only the application uses the former names: its routes replace the default ones
            foreach (array_intersect_key($names, $senders) as $legacyName => $name) {
                $senders[$name] = $senders[$legacyName];
            }
            foreach ($this->getWildcards($names, array_keys($senders)) as $legacyWildcard => $wildcards) {
                foreach ($wildcards as $wildcard) {
                    $senders[$wildcard] = $senders[$legacyWildcard];
                }
            }
            $locator->replaceArgument(0, $senders);
        }

        foreach (array_keys($container->findTaggedServiceIds('messenger.bus')) as $busId) {
            if (!$container->hasDefinition($busId . '.messenger.handlers_locator')) {
                continue;
            }

            $locator = $container->getDefinition($busId . '.messenger.handlers_locator');
            /** @var array<string, IteratorArgument> $handlers */
            $handlers = $locator->getArgument(0);
            foreach (array_intersect_key($names, $handlers) as $legacyName => $name) {
                $handlers[$name] = new IteratorArgument([
                    ...(isset($handlers[$name]) ? $handlers[$name]->getValues() : []),
                    ...$handlers[$legacyName]->getValues(),
                ]);
            }
            $locator->replaceArgument(0, $handlers);
        }
    }

    /**
     * @param array<string, string> $names
     * @param string[] $types
     *
     * @return array<string, string[]> The wildcards of the new namespaces, indexed by the former ones
     */
    private function getWildcards(array $names, array $types): array
    {
        $wildcards = [];
        foreach ($types as $type) {
            if (1 !== preg_match('/^(Sylius\\\\(?:Bundle|Component)\\\\.+\\\\)\*$/', $type, $matches)) {
                continue;
            }

            foreach ($names as $legacyName => $name) {
                if (!str_starts_with($legacyName, $matches[1])) {
                    continue;
                }

                $suffix = substr($legacyName, \strlen($matches[1]));
                $namespace = str_ends_with($name, '\\' . $suffix) ? substr($name, 0, -\strlen($suffix)) : substr($name, 0, (int) strrpos($name, '\\') + 1);
                $wildcards[$type][$namespace] = $namespace . '*';
            }
        }

        return $wildcards;
    }
}
