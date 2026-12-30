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

namespace Sylius\Abstraction\LegacyNames;

use Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler\LegacyAttributesPass;
use Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler\LegacyFormTypesPass;
use Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler\LegacyMappingFilesPass;
use Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler\LegacyMessagesPass;
use Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler\LegacyParametersPass;
use Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler\LegacyServiceIdsPass;
use Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler\LegacyTagsPass;
use Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler\LegacyTargetEntitiesPass;
use Symfony\Component\DependencyInjection\Alias;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Keeps the former names of the moved classes working where class aliases are not enough:
 * the container, Doctrine and Symfony compare the names as written in the code or in the configuration.
 */
final class LegacyNames
{
    private const PARAMETER = '.sylius.legacy_names';

    /**
     * To be called when building a bundle whose classes have moved.
     *
     * @param array<string, string> $names The new names of the classes, indexed by the former ones
     */
    public static function register(ContainerBuilder $container, array $names): void
    {
        $isFirstCall = !$container->hasParameter(self::PARAMETER);
        $container->setParameter(self::PARAMETER, array_merge(self::all($container), $names));

        if (!$isFirstCall) {
            return;
        }

        // Before the passes of the application, which may use the former names
        $container->addCompilerPass(new LegacyParametersPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 1024);
        $container->addCompilerPass(new LegacyAttributesPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 1024);
        $legacyServiceIdsPass = new LegacyServiceIdsPass();
        $container->addCompilerPass($legacyServiceIdsPass, PassConfig::TYPE_BEFORE_OPTIMIZATION, 1024);
        // Between the autoconfiguration, which adds the tags, and the passes that read them
        $container->addCompilerPass(new LegacyTagsPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 10);
        // After the passes of the application and of the framework, which may register services or change the arguments
        $container->addCompilerPass($legacyServiceIdsPass, PassConfig::TYPE_BEFORE_OPTIMIZATION, -1024);
        $container->addCompilerPass(new LegacyTargetEntitiesPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, -1024);
        $container->addCompilerPass(new LegacyFormTypesPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, -1024);
        $container->addCompilerPass(new LegacyMappingFilesPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, -1024);
        $container->addCompilerPass(new LegacyMessagesPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, -1024);
    }

    /**
     * Replaces the former names in a value, such as the configuration that an extension loads.
     *
     * @template T
     *
     * @param T $value
     *
     * @return T
     */
    public static function resolve(ContainerBuilder $container, mixed $value): mixed
    {
        $names = self::all($container);
        $resolve = static function (mixed $value) use ($names, &$resolve): mixed {
            if (is_array($value)) {
                return array_map($resolve, $value);
            }

            return is_string($value) ? $names[ltrim($value, '\\')] ?? $value : $value;
        };

        return $resolve($value);
    }

    /**
     * To be called by the compiler passes that set or replace the alias of a type, so that its former name follows at once.
     */
    public static function setAlias(ContainerBuilder $container, string $id, string $target): void
    {
        $container->setAlias($id, $target);

        $legacyId = array_search($id, self::all($container), true);
        if (false !== $legacyId) {
            self::deprecate($container->setAlias($legacyId, $id), $id);
        }
    }

    /** @internal */
    public static function deprecate(Alias $alias, string $id): void
    {
        $alias->setDeprecated('sylius/sylius', '2.4', sprintf('The "%%alias_id%%" service alias is deprecated, use "%s" instead.', $id));
    }

    /**
     * @internal
     *
     * @return array<string, string>
     */
    public static function all(ContainerBuilder $container): array
    {
        /** @var array<string, string> $names */
        $names = $container->hasParameter(self::PARAMETER) ? $container->getParameter(self::PARAMETER) : [];

        return $names;
    }
}
