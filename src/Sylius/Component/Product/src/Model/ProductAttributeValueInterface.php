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

use Sylius\Component\Attribute\Model\AttributeValueInterface as BaseAttributeValueInterface;

interface ProductAttributeValueInterface extends BaseAttributeValueInterface
{
    public function getProduct(): ?ProductInterface;

    public function setProduct(?ProductInterface $product): void;
}

if (!interface_exists(\Sylius\Component\Product\Model\ProductAttributeValueInterface::class, false)) {
    class_alias(ProductAttributeValueInterface::class, \Sylius\Component\Product\Model\ProductAttributeValueInterface::class);
}
