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

use Sylius\Product\Model\ProductOptionValueTranslationInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ProductOptionValueTranslationInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ProductOptionValueTranslationRepositoryInterface extends RepositoryInterface
{
}

if (!interface_exists(\Sylius\Component\Product\Repository\ProductOptionValueTranslationRepositoryInterface::class, false)) {
    class_alias(ProductOptionValueTranslationRepositoryInterface::class, \Sylius\Component\Product\Repository\ProductOptionValueTranslationRepositoryInterface::class);
}
