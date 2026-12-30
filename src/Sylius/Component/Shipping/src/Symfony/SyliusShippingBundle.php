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

namespace Sylius\Shipping\Symfony;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\AbstractResourceBundle;
use Sylius\Bundle\ResourceBundle\SyliusResourceBundle;
use Sylius\Shipping\Symfony\DependencyInjection\Compiler\CompositeShippingMethodEligibilityCheckerPass;
use Sylius\Shipping\Symfony\DependencyInjection\Compiler\RegisterCalculatorsPass;
use Sylius\Shipping\Symfony\DependencyInjection\Compiler\RegisterRuleCheckersPass;
use Sylius\Shipping\Symfony\DependencyInjection\Compiler\RegisterShippingMethodsResolversPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class SyliusShippingBundle extends AbstractResourceBundle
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

        $container->addCompilerPass(new CompositeShippingMethodEligibilityCheckerPass());
        $container->addCompilerPass(new RegisterCalculatorsPass());
        $container->addCompilerPass(new RegisterRuleCheckersPass());
        $container->addCompilerPass(new RegisterShippingMethodsResolversPass());
    }

    public function getPath(): string
    {
        return \dirname(__DIR__, 2);
    }

    protected function getModelNamespace(): string
    {
        return 'Sylius\Shipping\Model';
    }
}

if (!class_exists(\Sylius\Bundle\ShippingBundle\SyliusShippingBundle::class, false)) {
    class_alias(SyliusShippingBundle::class, \Sylius\Bundle\ShippingBundle\SyliusShippingBundle::class);
}
