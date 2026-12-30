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

use Sylius\Component\Attribute\Model\AttributeInterface as BaseAttributeInterface;

interface ProductAttributeInterface extends BaseAttributeInterface
{
    public function getNameByLocaleCode(string $localeCode): string;
}

if (!interface_exists(\Sylius\Component\Product\Model\ProductAttributeInterface::class, false)) {
    class_alias(ProductAttributeInterface::class, \Sylius\Component\Product\Model\ProductAttributeInterface::class);
}
