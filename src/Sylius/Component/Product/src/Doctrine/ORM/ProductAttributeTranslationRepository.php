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
use Sylius\Product\Model\ProductAttributeTranslationInterface;
use Sylius\Product\Repository\ProductAttributeTranslationRepositoryInterface;

/**
 * @template T of ProductAttributeTranslationInterface
 *
 * @implements ProductAttributeTranslationRepositoryInterface<T>
 */
class ProductAttributeTranslationRepository extends EntityRepository implements ProductAttributeTranslationRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAttributeTranslationRepository::class, false)) {
    class_alias(ProductAttributeTranslationRepository::class, \Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAttributeTranslationRepository::class);
}
