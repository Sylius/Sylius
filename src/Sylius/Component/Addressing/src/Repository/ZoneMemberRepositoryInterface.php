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

namespace Sylius\Addressing\Repository;

use Sylius\Addressing\Model\ZoneMemberInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ZoneMemberInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ZoneMemberRepositoryInterface extends RepositoryInterface
{
}

if (!interface_exists(\Sylius\Component\Addressing\Repository\ZoneMemberRepositoryInterface::class, false)) {
    class_alias(ZoneMemberRepositoryInterface::class, \Sylius\Component\Addressing\Repository\ZoneMemberRepositoryInterface::class);
}
