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

namespace Sylius\Bundle\AdminBundle\DependencyInjection\Compiler;

use Sylius\Bundle\AdminBundle\DependencyInjection\SyliusAdminExtension;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * With "sylius_admin.ui: shadcn", "@SyliusAdmin/..." templates are first looked up in ui/shadcn/templates.
 *
 * The directory is registered right before the templates of the bundle, so the application overrides
 * (templates/bundles/SyliusAdminBundle) still win, and every template not ported yet falls back to the Bootstrap one.
 */
final class ShadcnTemplatesPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if ('shadcn' !== $container->getParameter('sylius.admin.ui') || !$container->hasDefinition('twig.loader.native_filesystem')) {
            return;
        }

        $loader = $container->getDefinition('twig.loader.native_filesystem');
        $bundleTemplatesPath = realpath(\dirname(__DIR__, 2) . '/templates');
        $calls = [];

        foreach ($loader->getMethodCalls() as [$method, $arguments]) {
            if ('addPath' === $method && 'SyliusAdmin' === ($arguments[1] ?? null) && realpath($arguments[0]) === $bundleTemplatesPath) {
                $calls[] = ['addPath', [realpath(SyliusAdminExtension::SHADCN_TEMPLATES_PATH), 'SyliusAdmin']];
            }

            $calls[] = [$method, $arguments];
        }

        $loader->setMethodCalls($calls);
    }
}
