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

namespace Sylius\Addressing\Provider;

use Sylius\Addressing\Model\AddressInterface;

interface ProvinceNamingProviderInterface
{
    public function getName(AddressInterface $address): string;

    public function getAbbreviation(AddressInterface $address): string;
}

if (!interface_exists(\Sylius\Component\Addressing\Provider\ProvinceNamingProviderInterface::class, false)) {
    class_alias(ProvinceNamingProviderInterface::class, \Sylius\Component\Addressing\Provider\ProvinceNamingProviderInterface::class);
}
