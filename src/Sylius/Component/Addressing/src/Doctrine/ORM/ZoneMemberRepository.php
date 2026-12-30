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

use Sylius\Addressing\Model\ZoneMemberInterface;
use Sylius\Addressing\Repository\ZoneMemberRepositoryInterface;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;

/**
 * @implements ZoneMemberRepositoryInterface<ZoneMemberInterface>
 */
class ZoneMemberRepository extends EntityRepository implements ZoneMemberRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Doctrine\ORM\ZoneMemberRepository::class, false)) {
    class_alias(ZoneMemberRepository::class, \Sylius\Bundle\AddressingBundle\Doctrine\ORM\ZoneMemberRepository::class);
}
