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

final class AddressComparator implements AddressComparatorInterface
{
    public function equal(AddressInterface $firstAddress, AddressInterface $secondAddress): bool
    {
        return $this->normalizeAddress($firstAddress) === $this->normalizeAddress($secondAddress);
    }

    /** @return array<string|int> */
    private function normalizeAddress(AddressInterface $address): array
    {
        return array_map(function ($value) {
            return mb_strtolower(trim((string) $value));
        }, [
            $address->getCity(),
            $address->getCompany(),
            $address->getCountryCode(),
            $address->getFirstName(),
            $address->getLastName(),
            $address->getPhoneNumber(),
            $address->getPostcode(),
            $address->getProvinceCode(),
            $address->getProvinceName(),
            $address->getStreet(),
        ]);
    }
}

if (!class_exists(\Sylius\Component\Addressing\Comparator\AddressComparator::class, false)) {
    class_alias(AddressComparator::class, \Sylius\Component\Addressing\Comparator\AddressComparator::class);
}
