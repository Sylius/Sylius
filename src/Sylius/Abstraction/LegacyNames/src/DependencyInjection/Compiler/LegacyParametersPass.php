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
 * Resolves the former names in the parameters whose class names are compared with the ones of the objects or of the metadata.
 *
 * @internal
 */
final class LegacyParametersPass implements CompilerPassInterface
{
    private const PARAMETERS = ['sylius.attribute.subjects', 'sylius.resources', 'sylius.review.subjects'];

    public function process(ContainerBuilder $container): void
    {
        foreach ($container->getParameterBag()->all() as $parameter => $value) {
            if (in_array($parameter, self::PARAMETERS, true) || 1 === preg_match('/^[^.]+\.model\..+\.class$/', $parameter)) {
                $container->setParameter($parameter, LegacyNames::resolve($container, $value));
            }
        }

        $this->processExceptionStatuses($container);
        $this->processAllowedClasses($container);
    }

    /**
     * API Platform uses the first status that matches: the one that the application configured with a former name replaces the default one.
     */
    private function processExceptionStatuses(ContainerBuilder $container): void
    {
        if (!$container->hasParameter('api_platform.exception_to_status')) {
            return;
        }

        /** @var array<string, int> $statuses */
        $statuses = $container->getParameter('api_platform.exception_to_status');
        foreach (array_intersect_key(LegacyNames::all($container), $statuses) as $legacyName => $name) {
            $statuses[$name] = $statuses[$legacyName];
            unset($statuses[$legacyName]);
        }

        $container->setParameter('api_platform.exception_to_status', $statuses);
    }

    /**
     * The payment data may have been serialized with any of the names.
     */
    private function processAllowedClasses(ContainerBuilder $container): void
    {
        $classes = $container->hasParameter('sylius.encryption.allowed_classes') ? $container->getParameter('sylius.encryption.allowed_classes') : null;
        if (!is_array($classes)) {
            return;
        }

        foreach (LegacyNames::all($container) as $legacyName => $name) {
            if ([] !== array_intersect([$legacyName, $name], $classes)) {
                $classes = [...$classes, $legacyName, $name];
            }
        }

        $container->setParameter('sylius.encryption.allowed_classes', array_values(array_unique($classes)));
    }
}
