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

namespace Sylius\Product\Doctrine\ORM;

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Product\Model\ProductVariantTranslationInterface;
use Sylius\Product\Repository\ProductVariantTranslationRepositoryInterface;

/**
 * @template T of ProductVariantTranslationInterface
 *
 * @implements ProductVariantTranslationRepositoryInterface<T>
 */
class ProductVariantTranslationRepository extends EntityRepository implements ProductVariantTranslationRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductVariantTranslationRepository::class, false)) {
    class_alias(ProductVariantTranslationRepository::class, \Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductVariantTranslationRepository::class);
}
