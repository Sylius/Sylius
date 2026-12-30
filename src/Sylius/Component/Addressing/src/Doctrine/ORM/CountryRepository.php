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

use Sylius\Addressing\Model\CountryInterface;
use Sylius\Addressing\Repository\CountryRepositoryInterface;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;

/**
 * @implements CountryRepositoryInterface<CountryInterface>
 */
class CountryRepository extends EntityRepository implements CountryRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Doctrine\ORM\CountryRepository::class, false)) {
    class_alias(CountryRepository::class, \Sylius\Bundle\AddressingBundle\Doctrine\ORM\CountryRepository::class);
}
