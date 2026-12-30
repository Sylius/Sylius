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

use Sylius\Product\Model\ProductInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ProductInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ProductRepositoryInterface extends RepositoryInterface
{
    /** @return T[] */
    public function findByName(string $name, string $locale): array;

    /** @return T[] */
    public function findByNamePart(string $phrase, string $locale, ?int $limit = null): array;

    /** @return iterable<T> */
    public function findByPhrase(string $phrase, string $locale, ?int $limit = null): iterable;
}

if (!interface_exists(\Sylius\Component\Product\Repository\ProductRepositoryInterface::class, false)) {
    class_alias(ProductRepositoryInterface::class, \Sylius\Component\Product\Repository\ProductRepositoryInterface::class);
}
