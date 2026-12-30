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

namespace Sylius\Addressing\Comparator;

use Sylius\Addressing\Model\AddressInterface;

interface AddressComparatorInterface
{
    public function equal(AddressInterface $firstAddress, AddressInterface $secondAddress): bool;
}

if (!interface_exists(\Sylius\Component\Addressing\Comparator\AddressComparatorInterface::class, false)) {
    class_alias(AddressComparatorInterface::class, \Sylius\Component\Addressing\Comparator\AddressComparatorInterface::class);
}
