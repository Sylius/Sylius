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

namespace Sylius\Core\Promotion\Remover;

use Sylius\Core\Model\OrderInterface;

interface UnusedPromotionCouponRemoverInterface
{
    public function remove(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Component\Core\Promotion\Remover\UnusedPromotionCouponRemoverInterface::class, false)) {
    class_alias(UnusedPromotionCouponRemoverInterface::class, \Sylius\Component\Core\Promotion\Remover\UnusedPromotionCouponRemoverInterface::class);
}
