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

namespace Sylius\Addressing\Doctrine\ORM;

use Sylius\Addressing\Model\AddressInterface;
use Sylius\Addressing\Repository\AddressRepositoryInterface;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;

/**
 * @implements AddressRepositoryInterface<AddressInterface>
 */
class AddressRepository extends EntityRepository implements AddressRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Doctrine\ORM\AddressRepository::class, false)) {
    class_alias(AddressRepository::class, \Sylius\Bundle\AddressingBundle\Doctrine\ORM\AddressRepository::class);
}
