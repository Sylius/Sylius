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

use Sylius\Addressing\Model\ProvinceInterface;
use Sylius\Addressing\Repository\ProvinceRepositoryInterface;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;

/**
 * @implements ProvinceRepositoryInterface<ProvinceInterface>
 */
class ProvinceRepository extends EntityRepository implements ProvinceRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Doctrine\ORM\ProvinceRepository::class, false)) {
    class_alias(ProvinceRepository::class, \Sylius\Bundle\AddressingBundle\Doctrine\ORM\ProvinceRepository::class);
}
