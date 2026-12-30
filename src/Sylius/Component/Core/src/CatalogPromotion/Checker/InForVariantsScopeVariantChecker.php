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

namespace Sylius\Core\CatalogPromotion\Checker;

use Sylius\Component\Promotion\Model\CatalogPromotionScopeInterface;
use Sylius\Core\Model\ProductVariantInterface;
use Webmozart\Assert\Assert;

final class InForVariantsScopeVariantChecker implements VariantInScopeCheckerInterface
{
    public const TYPE = 'for_variants';

    public function inScope(CatalogPromotionScopeInterface $scope, ProductVariantInterface $productVariant): bool
    {
        $configuration = $scope->getConfiguration();
        Assert::keyExists($configuration, 'variants', 'This rule should have configured variants');

        return in_array($productVariant->getCode(), $configuration['variants'], true);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\InForVariantsScopeVariantChecker::class, false)) {
    class_alias(InForVariantsScopeVariantChecker::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\InForVariantsScopeVariantChecker::class);
}
