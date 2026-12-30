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

namespace Sylius\Core\Model;

use Sylius\Component\Promotion\Model\PromotionCouponInterface as BasePromotionCouponInterface;
use Sylius\Resource\Model\VersionedInterface;

interface PromotionCouponInterface extends BasePromotionCouponInterface, VersionedInterface
{
    public function getPerCustomerUsageLimit(): ?int;

    public function setPerCustomerUsageLimit(?int $perCustomerUsageLimit): void;

    public function isReusableFromCancelledOrders(): bool;

    public function setReusableFromCancelledOrders(bool $reusableFromCancelledOrders): void;
}

if (!interface_exists(\Sylius\Component\Core\Model\PromotionCouponInterface::class, false)) {
    class_alias(PromotionCouponInterface::class, \Sylius\Component\Core\Model\PromotionCouponInterface::class);
}
