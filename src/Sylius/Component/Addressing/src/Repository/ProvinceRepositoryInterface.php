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

use Sylius\Addressing\Model\ProvinceInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ProvinceInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ProvinceRepositoryInterface extends RepositoryInterface
{
}

if (!interface_exists(\Sylius\Component\Addressing\Repository\ProvinceRepositoryInterface::class, false)) {
    class_alias(ProvinceRepositoryInterface::class, \Sylius\Component\Addressing\Repository\ProvinceRepositoryInterface::class);
}
