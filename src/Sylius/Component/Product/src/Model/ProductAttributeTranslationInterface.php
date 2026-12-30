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

use Sylius\Component\Attribute\Model\AttributeTranslationInterface as BaseAttributeTranslationInterface;

interface ProductAttributeTranslationInterface extends BaseAttributeTranslationInterface
{
}

if (!interface_exists(\Sylius\Component\Product\Model\ProductAttributeTranslationInterface::class, false)) {
    class_alias(ProductAttributeTranslationInterface::class, \Sylius\Component\Product\Model\ProductAttributeTranslationInterface::class);
}
