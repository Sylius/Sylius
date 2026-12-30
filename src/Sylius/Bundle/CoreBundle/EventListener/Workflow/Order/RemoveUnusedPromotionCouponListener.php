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

namespace Sylius\Bundle\CoreBundle\EventListener\Workflow\Order;

class_exists(\Sylius\Core\Symfony\EventListener\Workflow\Order\RemoveUnusedPromotionCouponListener::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Symfony\EventListener\Workflow\Order\RemoveUnusedPromotionCouponListener" instead. */
    final class RemoveUnusedPromotionCouponListener extends \Sylius\Core\Symfony\EventListener\Workflow\Order\RemoveUnusedPromotionCouponListener
    {
    }
}
