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

namespace Sylius\Locale\Symfony\DependencyInjection;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\DependencyInjection\Extension\AbstractResourceExtension;
use Sylius\Locale\Attribute\AsLocaleContext;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class SyliusLocaleExtension extends AbstractResourceExtension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configs = LegacyNames::resolve($container, $configs);
        $config = $this->processConfiguration($this->getConfiguration([], $container), $configs);
        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/../../../Resources/config'));

        $this->registerResources('sylius', $config['driver'], $config['resources'], $container);

        $loader->load('services.php');

        $container->setParameter('sylius_locale.locale', $config['locale']);

        $container->findDefinition('sylius.repository.locale')->setLazy(true);

        $this->registerAutoconfiguration($container);
    }

    private function registerAutoconfiguration(ContainerBuilder $container): void
    {
        $container->registerAttributeForAutoconfiguration(
            AsLocaleContext::class,
            static function (ChildDefinition $definition, AsLocaleContext $attribute): void {
                $definition->addTag(AsLocaleContext::SERVICE_TAG, ['priority' => $attribute->getPriority()]);
            },
        );
    }
}

if (!class_exists(\Sylius\Bundle\LocaleBundle\DependencyInjection\SyliusLocaleExtension::class, false)) {
    class_alias(SyliusLocaleExtension::class, \Sylius\Bundle\LocaleBundle\DependencyInjection\SyliusLocaleExtension::class);
}
