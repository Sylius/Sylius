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

namespace Sylius\Addressing\Checker;

use Sylius\Addressing\Model\CountryInterface;

interface CountryProvincesDeletionCheckerInterface
{
    public function isDeletable(CountryInterface $country): bool;
}

if (!interface_exists(\Sylius\Component\Addressing\Checker\CountryProvincesDeletionCheckerInterface::class, false)) {
    class_alias(CountryProvincesDeletionCheckerInterface::class, \Sylius\Component\Addressing\Checker\CountryProvincesDeletionCheckerInterface::class);
}
