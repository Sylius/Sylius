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
use Sylius\Product\Model\ProductOptionValueTranslationInterface;
use Sylius\Product\Repository\ProductOptionValueTranslationRepositoryInterface;

/**
 * @template T of ProductOptionValueTranslationInterface
 *
 * @implements ProductOptionValueTranslationRepositoryInterface<T>
 */
class ProductOptionValueTranslationRepository extends EntityRepository implements ProductOptionValueTranslationRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductOptionValueTranslationRepository::class, false)) {
    class_alias(ProductOptionValueTranslationRepository::class, \Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductOptionValueTranslationRepository::class);
}
