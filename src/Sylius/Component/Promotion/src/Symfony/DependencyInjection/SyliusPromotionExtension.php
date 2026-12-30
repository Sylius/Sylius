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

namespace Sylius\Promotion\Symfony\DependencyInjection;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\DependencyInjection\Extension\AbstractResourceExtension;
use Sylius\Promotion\Attribute\AsCatalogPromotionVariantChecker;
use Sylius\Promotion\Attribute\AsPromotionAction;
use Sylius\Promotion\Attribute\AsPromotionCouponEligibilityChecker;
use Sylius\Promotion\Attribute\AsPromotionEligibilityChecker;
use Sylius\Promotion\Attribute\AsPromotionRuleChecker;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class SyliusPromotionExtension extends AbstractResourceExtension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configs = LegacyNames::resolve($container, $configs);
        $config = $this->processConfiguration($this->getConfiguration([], $container), $configs);
        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/../../../Resources/config'));

        $loader->load('services.php');
        $loader->load(sprintf('services/integrations/%s.php', $config['driver']));

        $this->registerResources('sylius', $config['driver'], $config['resources'], $container);
        $this->registerValidationParameters($container, $config);
        $this->registerAutoconfiguration($container);
    }

    /** @param array<string, array<string, array<array-key, string,>>> $configuration */
    private function registerValidationParameters(ContainerBuilder $container, array $configuration): void
    {
        $container->setParameter('sylius.promotion.promotion_action.validation_groups', $configuration['promotion_action']['validation_groups']);
        $container->setParameter('sylius.promotion.promotion_rule.validation_groups', $configuration['promotion_rule']['validation_groups']);
        $container->setParameter('sylius.promotion.catalog_promotion_action.validation_groups', $configuration['catalog_promotion_action']['validation_groups']);
        $container->setParameter('sylius.promotion.catalog_promotion_scope.validation_groups', $configuration['catalog_promotion_scope']['validation_groups']);
    }

    private function registerAutoconfiguration(ContainerBuilder $container): void
    {
        $container->registerAttributeForAutoconfiguration(
            AsCatalogPromotionVariantChecker::class,
            static function (ChildDefinition $definition, AsCatalogPromotionVariantChecker $attribute): void {
                $definition->addTag(AsCatalogPromotionVariantChecker::SERVICE_TAG, [
                    'type' => $attribute->getType(),
                    'priority' => $attribute->getPriority(),
                ]);
            },
        );

        $container->registerAttributeForAutoconfiguration(
            AsPromotionAction::class,
            static function (ChildDefinition $definition, AsPromotionAction $attribute): void {
                $definition->addTag(AsPromotionAction::SERVICE_TAG, [
                    'type' => $attribute->getType(),
                    'label' => $attribute->getLabel(),
                    'form_type' => $attribute->getFormType(),
                    'priority' => $attribute->getPriority(),
                ]);
            },
        );

        $container->registerAttributeForAutoconfiguration(
            AsPromotionCouponEligibilityChecker::class,
            static function (ChildDefinition $definition, AsPromotionCouponEligibilityChecker $attribute): void {
                $definition->addTag(AsPromotionCouponEligibilityChecker::SERVICE_TAG, ['priority' => $attribute->getPriority()]);
            },
        );

        $container->registerAttributeForAutoconfiguration(
            AsPromotionEligibilityChecker::class,
            static function (ChildDefinition $definition, AsPromotionEligibilityChecker $attribute): void {
                $definition->addTag(AsPromotionEligibilityChecker::SERVICE_TAG, ['priority' => $attribute->getPriority()]);
            },
        );

        $container->registerAttributeForAutoconfiguration(
            AsPromotionRuleChecker::class,
            static function (ChildDefinition $definition, AsPromotionRuleChecker $attribute): void {
                $definition->addTag(AsPromotionRuleChecker::SERVICE_TAG, [
                    'type' => $attribute->getType(),
                    'label' => $attribute->getLabel(),
                    'form_type' => $attribute->getFormType(),
                    'priority' => $attribute->getPriority(),
                ]);
            },
        );
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\DependencyInjection\SyliusPromotionExtension::class, false)) {
    class_alias(SyliusPromotionExtension::class, \Sylius\Bundle\PromotionBundle\DependencyInjection\SyliusPromotionExtension::class);
}
