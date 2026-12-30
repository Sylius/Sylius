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

namespace Sylius\Core\Shipping\Checker\Rule;

final class OrderTotalGreaterThanOrEqualRuleChecker extends OrderTotalRuleChecker
{
    public const TYPE = 'order_total_greater_than_or_equal';

    protected function compare(int $total, int $threshold): bool
    {
        return $total >= $threshold;
    }
}

if (!class_exists(\Sylius\Component\Core\Shipping\Checker\Rule\OrderTotalGreaterThanOrEqualRuleChecker::class, false)) {
    class_alias(OrderTotalGreaterThanOrEqualRuleChecker::class, \Sylius\Component\Core\Shipping\Checker\Rule\OrderTotalGreaterThanOrEqualRuleChecker::class);
}
