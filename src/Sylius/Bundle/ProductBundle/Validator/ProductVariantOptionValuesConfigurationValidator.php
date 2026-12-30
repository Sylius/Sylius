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

namespace Sylius\Bundle\ProductBundle\Validator;

class_exists(\Sylius\Product\Symfony\Validator\ProductVariantOptionValuesConfigurationValidator::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Product\Symfony\Validator\ProductVariantOptionValuesConfigurationValidator" instead. */
    final class ProductVariantOptionValuesConfigurationValidator extends \Sylius\Product\Symfony\Validator\ProductVariantOptionValuesConfigurationValidator
    {
    }
}
