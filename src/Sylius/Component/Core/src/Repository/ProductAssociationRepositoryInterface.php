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

namespace Sylius\Core\Repository;

use Sylius\Component\Product\Model\ProductAssociationInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ProductAssociationInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ProductAssociationRepositoryInterface extends RepositoryInterface
{
    public function findWithProductsWithinChannel(int $associationId, ChannelInterface $channel): ProductAssociationInterface;
}

if (!interface_exists(\Sylius\Component\Core\Repository\ProductAssociationRepositoryInterface::class, false)) {
    class_alias(ProductAssociationRepositoryInterface::class, \Sylius\Component\Core\Repository\ProductAssociationRepositoryInterface::class);
}
