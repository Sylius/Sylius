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

namespace Sylius\Product\Repository;

use Sylius\Product\Model\ProductAssociationTypeTranslationInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ProductAssociationTypeTranslationInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ProductAssociationTypeTranslationRepositoryInterface extends RepositoryInterface
{
}

if (!interface_exists(\Sylius\Component\Product\Repository\ProductAssociationTypeTranslationRepositoryInterface::class, false)) {
    class_alias(ProductAssociationTypeTranslationRepositoryInterface::class, \Sylius\Component\Product\Repository\ProductAssociationTypeTranslationRepositoryInterface::class);
}
