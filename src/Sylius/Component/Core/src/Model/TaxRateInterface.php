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

use Sylius\Component\Addressing\Model\ZoneInterface;
use Sylius\Component\Taxation\Model\TaxRateInterface as BaseTaxRateInterface;

interface TaxRateInterface extends BaseTaxRateInterface
{
    public function getZone(): ?ZoneInterface;

    public function setZone(?ZoneInterface $zone): void;
}

if (!interface_exists(\Sylius\Component\Core\Model\TaxRateInterface::class, false)) {
    class_alias(TaxRateInterface::class, \Sylius\Component\Core\Model\TaxRateInterface::class);
}
