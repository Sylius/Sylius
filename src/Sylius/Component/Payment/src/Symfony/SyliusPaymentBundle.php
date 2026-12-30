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

namespace Sylius\Payment\Symfony;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\AbstractResourceBundle;
use Sylius\Bundle\ResourceBundle\SyliusResourceBundle;
use Sylius\Payment\Symfony\DependencyInjection\Compiler\RegisterGatewayConfigTypePass;
use Sylius\Payment\Symfony\DependencyInjection\Compiler\RegisterPaymentMethodsResolversPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Payments component for Symfony applications.
 */
final class SyliusPaymentBundle extends AbstractResourceBundle
{
    /** @return string[] */
    public function getSupportedDrivers(): array
    {
        return [
            SyliusResourceBundle::DRIVER_DOCTRINE_ORM,
        ];
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        LegacyNames::register($container, require $this->getPath() . '/Resources/config/legacy_names.php');

        $container->addCompilerPass(new RegisterPaymentMethodsResolversPass());
        $container->addCompilerPass(new RegisterGatewayConfigTypePass());
    }

    public function getPath(): string
    {
        return \dirname(__DIR__, 2);
    }

    protected function getModelNamespace(): string
    {
        return 'Sylius\Payment\Model';
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\SyliusPaymentBundle::class, false)) {
    class_alias(SyliusPaymentBundle::class, \Sylius\Bundle\PaymentBundle\SyliusPaymentBundle::class);
}
