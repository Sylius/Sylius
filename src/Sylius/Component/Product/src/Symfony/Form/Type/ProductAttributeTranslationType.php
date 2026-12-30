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

namespace Sylius\Product\Symfony\Form\Type;

use Sylius\Bundle\AttributeBundle\Form\Type\AttributeTranslationType;

final class ProductAttributeTranslationType extends AttributeTranslationType
{
    public function getBlockPrefix(): string
    {
        return 'sylius_product_attribute_translation';
    }
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Form\Type\ProductAttributeTranslationType::class, false)) {
    class_alias(ProductAttributeTranslationType::class, \Sylius\Bundle\ProductBundle\Form\Type\ProductAttributeTranslationType::class);
}
