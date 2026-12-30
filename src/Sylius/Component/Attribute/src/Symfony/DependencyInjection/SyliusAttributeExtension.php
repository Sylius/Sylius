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

namespace Sylius\Attribute\Symfony\DependencyInjection;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Attribute\Attribute\AsAttributeType;
use Sylius\Bundle\ResourceBundle\DependencyInjection\Extension\AbstractResourceExtension;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class SyliusAttributeExtension extends AbstractResourceExtension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configs = LegacyNames::resolve($container, $configs);
        $config = $this->processConfiguration($this->getConfiguration([], $container), $configs);
        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/../../../Resources/config'));

        $loader->load('services.php');

        $this->registerResources('sylius', $config['driver'], $this->resolveResources($config['resources'], $container), $container);
        $this->registerAutoconfiguration($container);
    }

    /**
     * @param array<string, mixed> $resources
     *
     * @return array<string, mixed>
     */
    private function resolveResources(array $resources, ContainerBuilder $container): array
    {
        $container->setParameter('sylius.attribute.subjects', $resources);

        $resolvedResources = [];
        foreach ($resources as $subjectName => $subjectConfig) {
            foreach ($subjectConfig as $resourceName => $resourceConfig) {
                if (is_array($resourceConfig)) {
                    $resolvedResources[$subjectName . '_' . $resourceName] = $resourceConfig;
                }
            }
        }

        return $resolvedResources;
    }

    private function registerAutoconfiguration(ContainerBuilder $container): void
    {
        $container->registerAttributeForAutoconfiguration(
            AsAttributeType::class,
            static function (ChildDefinition $definition, AsAttributeType $attribute): void {
                $definition->addTag(AsAttributeType::SERVICE_TAG, [
                    'attribute_type' => $attribute->getType(),
                    'label' => $attribute->getLabel(),
                    'form_type' => $attribute->getFormType(),
                    'priority' => $attribute->getPriority(),
                    'configuration_form_type' => $attribute->getConfigurationFormType(),
                ]);
            },
        );
    }
}

if (!class_exists(\Sylius\Bundle\AttributeBundle\DependencyInjection\SyliusAttributeExtension::class, false)) {
    class_alias(SyliusAttributeExtension::class, \Sylius\Bundle\AttributeBundle\DependencyInjection\SyliusAttributeExtension::class);
}
