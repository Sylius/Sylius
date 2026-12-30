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

namespace Sylius\Bundle\ProductBundle\Doctrine\ORM;

class_exists(\Sylius\Product\Doctrine\ORM\ProductAttributeTranslationRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Product\Doctrine\ORM\ProductAttributeTranslationRepository" instead.
     *
     * @template T of \Sylius\Product\Model\ProductAttributeTranslationInterface
     *
     * @extends \Sylius\Product\Doctrine\ORM\ProductAttributeTranslationRepository<T>
     */
    class ProductAttributeTranslationRepository extends \Sylius\Product\Doctrine\ORM\ProductAttributeTranslationRepository
    {
    }
}
