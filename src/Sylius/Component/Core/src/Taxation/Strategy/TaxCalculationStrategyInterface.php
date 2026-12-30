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

namespace Sylius\Core\Taxation\Strategy;

use Sylius\Component\Addressing\Model\ZoneInterface;
use Sylius\Core\Model\OrderInterface;

interface TaxCalculationStrategyInterface
{
    public function applyTaxes(OrderInterface $order, ZoneInterface $zone): void;

    public function getType(): string;

    public function supports(OrderInterface $order, ZoneInterface $zone): bool;
}

if (!interface_exists(\Sylius\Component\Core\Taxation\Strategy\TaxCalculationStrategyInterface::class, false)) {
    class_alias(TaxCalculationStrategyInterface::class, \Sylius\Component\Core\Taxation\Strategy\TaxCalculationStrategyInterface::class);
}
