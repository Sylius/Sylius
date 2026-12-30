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

use Sylius\Product\Model\ProductAttributeTranslationInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ProductAttributeTranslationInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ProductAttributeTranslationRepositoryInterface extends RepositoryInterface
{
}

if (!interface_exists(\Sylius\Component\Product\Repository\ProductAttributeTranslationRepositoryInterface::class, false)) {
    class_alias(ProductAttributeTranslationRepositoryInterface::class, \Sylius\Component\Product\Repository\ProductAttributeTranslationRepositoryInterface::class);
}
