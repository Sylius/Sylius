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

namespace Sylius\Promotion\Symfony;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\AbstractResourceBundle;
use Sylius\Bundle\ResourceBundle\SyliusResourceBundle;
use Sylius\Promotion\Symfony\DependencyInjection\Compiler\CompositePromotionCouponEligibilityCheckerPass;
use Sylius\Promotion\Symfony\DependencyInjection\Compiler\CompositePromotionEligibilityCheckerPass;
use Sylius\Promotion\Symfony\DependencyInjection\Compiler\RegisterPromotionActionsPass;
use Sylius\Promotion\Symfony\DependencyInjection\Compiler\RegisterRuleCheckersPass;
use Sylius\Promotion\Symfony\DependencyInjection\Compiler\SetCatalogPromotionActionTypesPass;
use Sylius\Promotion\Symfony\DependencyInjection\Compiler\SetCatalogPromotionScopeTypesPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class SyliusPromotionBundle extends AbstractResourceBundle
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

        $container->addCompilerPass(new CompositePromotionEligibilityCheckerPass());
        $container->addCompilerPass(new CompositePromotionCouponEligibilityCheckerPass());

        $container->addCompilerPass(new RegisterRuleCheckersPass());
        $container->addCompilerPass(new RegisterPromotionActionsPass());

        $container->addCompilerPass(new SetCatalogPromotionActionTypesPass());
        $container->addCompilerPass(new SetCatalogPromotionScopeTypesPass());
    }

    public function getPath(): string
    {
        return \dirname(__DIR__, 2);
    }

    protected function getModelNamespace(): string
    {
        return 'Sylius\Promotion\Model';
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\SyliusPromotionBundle::class, false)) {
    class_alias(SyliusPromotionBundle::class, \Sylius\Bundle\PromotionBundle\SyliusPromotionBundle::class);
}
