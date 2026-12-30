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

namespace Sylius\Taxation\Symfony\DependencyInjection;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\DependencyInjection\Extension\AbstractResourceExtension;
use Sylius\Taxation\Attribute\AsTaxCalculator;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class SyliusTaxationExtension extends AbstractResourceExtension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configs = LegacyNames::resolve($container, $configs);
        $config = $this->processConfiguration($this->getConfiguration([], $container), $configs);
        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/../../../Resources/config'));

        $loader->load(sprintf('services/integrations/%s.php', $config['driver']));

        $this->registerResources('sylius', $config['driver'], $config['resources'], $container);

        $loader->load('services.php');

        $this->registerAutoconfiguration($container);
    }

    private function registerAutoconfiguration(ContainerBuilder $container): void
    {
        $container->registerAttributeForAutoconfiguration(
            AsTaxCalculator::class,
            static function (ChildDefinition $definition, AsTaxCalculator $attribute): void {
                $definition->addTag(AsTaxCalculator::SERVICE_TAG, [
                    'calculator' => $attribute->getCalculator(),
                    'priority' => $attribute->getPriority(),
                ]);
            },
        );
    }
}

if (!class_exists(\Sylius\Bundle\TaxationBundle\DependencyInjection\SyliusTaxationExtension::class, false)) {
    class_alias(SyliusTaxationExtension::class, \Sylius\Bundle\TaxationBundle\DependencyInjection\SyliusTaxationExtension::class);
}
