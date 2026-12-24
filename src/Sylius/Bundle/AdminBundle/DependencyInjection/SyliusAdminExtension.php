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

namespace Sylius\Bundle\AdminBundle\DependencyInjection;

use Sylius\ShadcnAdminUi\Symfony\SyliusShadcnAdminUiBundle;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;

final class SyliusAdminExtension extends Extension implements PrependExtensionInterface
{
    public const SHADCN_TEMPLATES_PATH = __DIR__ . '/../ui/shadcn/templates';

    /**
     * Hookables of sylius/shadcn-admin-ui that SyliusAdminBundle already renders elsewhere.
     *
     * @var array<string, list<string>>
     */
    private const SHADCN_DUPLICATED_HOOKABLES = [
        // SyliusAdminBundle renders the footer inside the content of every page
        'sylius_admin.common.create' => ['footer'],
        'sylius_admin.common.show' => ['footer'],
        'sylius_admin.common.update' => ['footer'],
        // Rendered by the "user_dropdown" hookable of SyliusAdminBundle (same template path)
        'sylius_admin.common.component.navbar.items' => ['user'],
    ];

    public function load(array $configs, ContainerBuilder $container): void
    {
        $config = $this->processConfiguration($this->getConfiguration([], $container), $configs);
        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));

        $container->setParameter('sylius.admin.ui', $config['ui']);
        $container->setParameter('sylius.admin.notification.enabled', $config['notifications']['enabled']);
        $container->setParameter('sylius.admin.notification.hub_enabled', $config['notifications']['hub_enabled']);
        $container->setParameter('sylius.admin.notification.frequency', $config['notifications']['frequency']);
        $container->setParameter('sylius.admin.shop_enabled', false);
        $container->setParameter('sylius.admin.twig.payment_method.excluded_gateways', $config['twig']['payment_method']['excluded_gateways']);

        if ($container->hasParameter('kernel.bundles')) {
            $bundles = $container->getParameter('kernel.bundles');
            if (array_key_exists('SyliusShopBundle', $bundles)) {
                $loader->load('services/integrations/shop.php');
                $container->setParameter('sylius.admin.shop_enabled', true);
            }
        }

        $loader->load('services.php');
    }

    public function prepend(ContainerBuilder $container): void
    {
        $config = $this->processConfiguration(new Configuration(), $container->getExtensionConfig($this->getAlias()));

        if ('shadcn' !== $config['ui']) {
            return;
        }

        $bundles = $container->getParameter('kernel.bundles');
        if (!isset($bundles['SyliusShadcnAdminUiBundle'], $bundles['SyliusAdminUiBundle'])) {
            throw new \LogicException('The "shadcn" admin UI requires the SyliusAdminUiBundle and the SyliusShadcnAdminUiBundle. Try running "composer require sylius/shadcn-admin-ui".');
        }

        // The Bootstrap/Tabler templates still used by SyliusAdminBundle, and a minimal replacement of Bootstrap JS.
        $container->prependExtensionConfig('framework', [
            'asset_mapper' => ['paths' => [
                __DIR__ . '/../ui/shadcn/assets' => '@sylius/admin-bundle',
                // Stimulus controllers shared with the Bootstrap UI, re-exported from ui/shadcn/assets/controllers/sylius/admin_bundle/
                __DIR__ . '/../Resources/assets/controllers' => '@sylius/admin-bundle/encore-controllers',
                // Inter font of the "sylius" theme (ui/shadcn/assets/styles/themes/sylius.css)
                __DIR__ . '/../Resources/assets/fonts' => '@sylius/admin-bundle/fonts',
            ]],
        ]);

        // Stimulus controllers of the shadcn templates: "sylius-admin--statistics-chart"...,
        // and the SyliusAdminBundle ones under their Webpack Encore identifiers: "sylius--admin-bundle--taxon-tree"...
        $container->prependExtensionConfig('stimulus', [
            'controller_paths' => [__DIR__ . '/../ui/shadcn/assets/controllers'],
        ]);

        $this->prependShadcnConfiguration($container);
    }

    /**
     * Prepends the configuration of sylius/shadcn-admin-ui (hooks, grid templates, component prefixes).
     *
     * Hookables sharing their name with a SyliusAdminBundle one are still configured by SyliusAdminBundle
     * (application level), but their "@SyliusAdmin/..." templates resolve to the shadcn ones (see ShadcnTemplatesPass).
     * Only the hookables that SyliusAdminBundle does not know (sidebar trigger, color themes...) come from here.
     */
    private function prependShadcnConfiguration(ContainerBuilder $container): void
    {
        $shadcnConfiguration = new ContainerBuilder($container->getParameterBag());
        foreach ($container->getExtensions() as $extension) {
            $shadcnConfiguration->registerExtension($extension);
        }

        $shadcnPath = \dirname((new \ReflectionClass(SyliusShadcnAdminUiBundle::class))->getFileName(), 3);
        (new PhpFileLoader($shadcnConfiguration, new FileLocator($shadcnPath . '/config')))->load('app.php');

        foreach ($shadcnConfiguration->getExtensions() as $alias => $extension) {
            // prependExtensionConfig() puts each config first: iterate backwards to keep their order.
            foreach (array_reverse($shadcnConfiguration->getExtensionConfig($alias)) as $config) {
                if ('sylius_twig_hooks' === $alias) {
                    $config = $this->removeDuplicatedHookables($config);
                }

                $container->prependExtensionConfig($alias, $config);
            }
        }
    }

    /**
     * @param array<string, mixed> $config
     *
     * @return array<string, mixed>
     */
    private function removeDuplicatedHookables(array $config): array
    {
        foreach (self::SHADCN_DUPLICATED_HOOKABLES as $hook => $hookables) {
            foreach ($hookables as $hookable) {
                unset($config['hooks'][$hook][$hookable]);
            }
        }

        return $config;
    }
}
