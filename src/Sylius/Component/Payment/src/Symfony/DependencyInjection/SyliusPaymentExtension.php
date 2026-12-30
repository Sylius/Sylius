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

namespace Sylius\Payment\Symfony\DependencyInjection;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\DependencyInjection\Extension\AbstractResourceExtension;
use Sylius\Payment\Attribute\AsGatewayConfigurationType;
use Sylius\Payment\Attribute\AsNotifyPaymentProvider;
use Sylius\Payment\Attribute\AsPaymentMethodsResolver;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class SyliusPaymentExtension extends AbstractResourceExtension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configs = LegacyNames::resolve($container, $configs);
        $config = $this->processConfiguration($this->getConfiguration([], $container), $configs);
        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/../../../Resources/config'));

        $this->registerResources('sylius', $config['driver'], $config['resources'], $container);

        $loader->load('services.php');

        $container->setParameter('sylius.payment_gateways', $config['gateways']);
        $container->setParameter('sylius.gateway_config.validation_groups', $config['gateway_config']['validation_groups']);
        $container->setParameter('sylius.payment_request.states_to_be_cancelled_when_payment_method_changed', $config['payment_request']['states_to_be_cancelled_when_payment_method_changed']);

        $this->configureEncryption($config['encryption'], $container);

        $this->registerAutoconfiguration($container);
    }

    private function registerAutoconfiguration(ContainerBuilder $container): void
    {
        $container->registerAttributeForAutoconfiguration(
            AsGatewayConfigurationType::class,
            static function (ChildDefinition $definition, AsGatewayConfigurationType $attribute): void {
                $definition->addTag(AsGatewayConfigurationType::SERVICE_TAG, [
                    'type' => $attribute->getType(),
                    'label' => $attribute->getLabel(),
                    'priority' => $attribute->getPriority(),
                ]);
            },
        );

        $container->registerAttributeForAutoconfiguration(
            AsPaymentMethodsResolver::class,
            static function (ChildDefinition $definition, AsPaymentMethodsResolver $attribute): void {
                $definition->addTag(AsPaymentMethodsResolver::SERVICE_TAG, [
                    'type' => $attribute->getType(),
                    'label' => $attribute->getLabel(),
                    'priority' => $attribute->getPriority(),
                ]);
            },
        );

        $container->registerAttributeForAutoconfiguration(
            AsNotifyPaymentProvider::class,
            static function (ChildDefinition $definition, AsNotifyPaymentProvider $attribute): void {
                $definition->addTag(AsNotifyPaymentProvider::SERVICE_TAG, [
                    'priority' => $attribute->getPriority(),
                ]);
            },
        );
    }

    /** @param array<string, mixed> $encryptionConfig */
    private function configureEncryption(
        array $encryptionConfig,
        ContainerBuilder $container,
    ): void {
        $container->setParameter('sylius.encryption.enabled', $encryptionConfig['enabled']);
        if (false === $encryptionConfig['enabled']) {
            $container->setParameter('sylius.encryption.disabled_for_factories', null);

            return;
        }

        $container->setParameter('sylius.encryption.strict_mode', $encryptionConfig['strict_mode']);
        $container->setParameter('sylius.encryption.allowed_classes', $encryptionConfig['allowed_classes']);
        $container->setParameter('sylius.encryption.disabled_for_factories', $encryptionConfig['disabled_for_factories']);

        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/../../../Resources/config/services/encryption'));

        $loader->load('encryption.php');
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\DependencyInjection\SyliusPaymentExtension::class, false)) {
    class_alias(SyliusPaymentExtension::class, \Sylius\Bundle\PaymentBundle\DependencyInjection\SyliusPaymentExtension::class);
}
