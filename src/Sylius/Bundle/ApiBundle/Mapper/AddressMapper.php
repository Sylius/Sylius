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

namespace Sylius\Bundle\ApiBundle\Mapper;

use Sylius\Component\Core\Model\AddressInterface;

final readonly class AddressMapper implements AddressMapperInterface
{
    public function mapExisting(AddressInterface $currentAddress, AddressInterface $targetAddress): AddressInterface
    {
        $countryCode = $targetAddress->getCountryCode();
        $countryChanged = $currentAddress->getCountryCode() !== $countryCode;

        $currentAddress->setFirstName($targetAddress->getFirstName());
        $currentAddress->setLastName($targetAddress->getLastName());
        $currentAddress->setCompany($targetAddress->getCompany());
        $currentAddress->setStreet($targetAddress->getStreet());
        $currentAddress->setCountryCode($countryCode);
        $currentAddress->setCity($targetAddress->getCity());
        $currentAddress->setPostcode($targetAddress->getPostcode());
        $currentAddress->setPhoneNumber($targetAddress->getPhoneNumber());

        if ($countryChanged || null !== $targetAddress->getProvinceCode() || null !== $targetAddress->getProvinceName()) {
            $currentAddress->setProvinceCode($targetAddress->getProvinceCode());
            $currentAddress->setProvinceName($targetAddress->getProvinceName());
        }

        return $currentAddress;
    }
}
