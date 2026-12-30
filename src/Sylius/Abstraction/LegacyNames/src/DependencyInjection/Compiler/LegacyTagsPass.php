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
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Resolves the former names in the tags, so that the listeners, the handlers and the extensions registered for them are called,
 * and keep their priorities.
 *
 * @internal
 */
final class LegacyTagsPass implements CompilerPassInterface
{
    private const ATTRIBUTES = [
        'doctrine.orm.entity_listener' => 'entity',
        'form.type_extension' => 'extended_type',
        'messenger.message_handler' => 'handles',
        'serializer.attribute_metadata' => 'for',
        'validator.attribute_metadata' => 'for',
    ];

    public function process(ContainerBuilder $container): void
    {
        $names = LegacyNames::all($container);

        foreach (self::ATTRIBUTES as $tag => $attribute) {
            foreach (array_keys($container->findTaggedServiceIds($tag)) as $id) {
                $definition = $container->getDefinition($id);
                /** @var array<int, array<string, mixed>> $tags */
                $tags = $definition->getTag($tag);
                $newTags = [];
                foreach ($tags as $attributes) {
                    // Messenger ignores the tags without options when others have some
                    if ([] === $attributes && [] !== array_filter($tags)) {
                        $newTags[] = $attributes;

                        continue;
                    }

                    $class = $attributes[$attribute] ?? $this->guessClass($container, $definition->getClass(), $tag, $attributes);
                    if (is_string($class) && isset($names[ltrim($class, '\\')])) {
                        $attributes[$attribute] = $names[ltrim($class, '\\')];
                    }
                    $newTags[] = $attributes;
                }

                if ($newTags === $tags) {
                    continue;
                }

                $definition->clearTag($tag);
                foreach ($newTags as $attributes) {
                    $definition->addTag($tag, $attributes);
                }
            }
        }
    }

    /**
     * Only finds the class when there is a single one: the other cases are left to the passes dedicated to the forms and to the messages.
     *
     * @param array<string, mixed> $attributes
     */
    private function guessClass(ContainerBuilder $container, ?string $serviceClass, string $tag, array $attributes): ?string
    {
        if (!in_array($tag, ['form.type_extension', 'messenger.message_handler'], true)) {
            return null;
        }

        $reflection = $container->getReflectionClass($serviceClass, false);
        if (null === $reflection) {
            return null;
        }

        if ('form.type_extension' === $tag) {
            if (!$reflection->hasMethod('getExtendedTypes')) {
                return null;
            }

            /** @var iterable<string> $types */
            $types = $reflection->getMethod('getExtendedTypes')->invoke(null);
            $types = [...$types];

            return 1 === count($types) ? $types[0] : null;
        }

        $method = $attributes['method'] ?? '__invoke';
        if (!is_string($method) || !$reflection->hasMethod($method)) {
            return null;
        }

        $type = ($reflection->getMethod($method)->getParameters()[0] ?? null)?->getType();

        return $type instanceof \ReflectionNamedType && !$type->isBuiltin() ? $type->getName() : null;
    }
}
