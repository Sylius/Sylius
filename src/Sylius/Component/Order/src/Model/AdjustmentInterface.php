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

namespace Sylius\Order\Model;

use Sylius\Resource\Model\ResourceInterface;
use Sylius\Resource\Model\TimestampableInterface;

interface AdjustmentInterface extends ResourceInterface, TimestampableInterface
{
    public function getAdjustable(): ?AdjustableInterface;

    public function setAdjustable(?AdjustableInterface $adjustable): void;

    public function getType(): ?string;

    public function setType(?string $type): void;

    public function getLabel(): ?string;

    public function setLabel(?string $label): void;

    public function getAmount(): int;

    public function setAmount(int $amount): void;

    public function isNeutral(): bool;

    public function setNeutral(bool $neutral): void;

    public function isLocked(): bool;

    public function lock(): void;

    public function unlock(): void;

    /**
     * Adjustments with amount < 0 are called "charges".
     */
    public function isCharge(): bool;

    /**
     * Adjustments with amount > 0 are called "credits".
     */
    public function isCredit(): bool;

    public function getOriginCode(): ?string;

    public function setOriginCode(?string $originCode): void;

    public function getOrder(): ?OrderInterface;

    public function getOrderItem(): ?OrderItemInterface;

    public function getOrderItemUnit(): ?OrderItemUnitInterface;

    /** @return array<mixed> */
    public function getDetails(): array;

    /** @param array<mixed> $details */
    public function setDetails(array $details): void;
}

if (!interface_exists(\Sylius\Component\Order\Model\AdjustmentInterface::class, false)) {
    class_alias(AdjustmentInterface::class, \Sylius\Component\Order\Model\AdjustmentInterface::class);
}
