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

namespace Sylius\Core\Order\Checker;

use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Model\PromotionInterface;

interface OrderPromotionsIntegrityCheckerInterface
{
    public function check(OrderInterface $order): ?PromotionInterface;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Order\Checker\OrderPromotionsIntegrityCheckerInterface::class, false)) {
    class_alias(OrderPromotionsIntegrityCheckerInterface::class, \Sylius\Bundle\CoreBundle\Order\Checker\OrderPromotionsIntegrityCheckerInterface::class);
}
