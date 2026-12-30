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

namespace Sylius\Product\Model;

use Sylius\Component\Attribute\Model\AttributeTranslation as BaseAttributeTranslation;

class ProductAttributeTranslation extends BaseAttributeTranslation implements ProductAttributeTranslationInterface
{
}

if (!class_exists(\Sylius\Component\Product\Model\ProductAttributeTranslation::class, false)) {
    class_alias(ProductAttributeTranslation::class, \Sylius\Component\Product\Model\ProductAttributeTranslation::class);
}
