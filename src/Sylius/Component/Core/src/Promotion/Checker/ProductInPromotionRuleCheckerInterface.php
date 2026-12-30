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

namespace Sylius\Core\Promotion\Checker;

use Sylius\Core\Model\ProductInterface;

interface ProductInPromotionRuleCheckerInterface
{
    public function isInUse(ProductInterface $product): bool;
}

if (!interface_exists(\Sylius\Component\Core\Promotion\Checker\ProductInPromotionRuleCheckerInterface::class, false)) {
    class_alias(ProductInPromotionRuleCheckerInterface::class, \Sylius\Component\Core\Promotion\Checker\ProductInPromotionRuleCheckerInterface::class);
}
