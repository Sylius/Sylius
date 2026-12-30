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

namespace Sylius\Addressing\Model;

use Sylius\Resource\Model\CodeAwareInterface;
use Sylius\Resource\Model\ResourceInterface;

interface ProvinceInterface extends ResourceInterface, CodeAwareInterface
{
    public function getName(): ?string;

    public function setName(?string $name): void;

    public function getAbbreviation(): ?string;

    public function setAbbreviation(?string $abbreviation): void;

    public function getCountry(): ?CountryInterface;

    public function setCountry(?CountryInterface $country): void;
}

if (!interface_exists(\Sylius\Component\Addressing\Model\ProvinceInterface::class, false)) {
    class_alias(ProvinceInterface::class, \Sylius\Component\Addressing\Model\ProvinceInterface::class);
}
