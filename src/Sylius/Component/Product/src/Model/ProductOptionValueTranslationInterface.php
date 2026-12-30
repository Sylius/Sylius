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

use Sylius\Resource\Model\ResourceInterface;
use Sylius\Resource\Model\TranslationInterface;

interface ProductOptionValueTranslationInterface extends ResourceInterface, TranslationInterface
{
    public function getValue(): ?string;

    public function setValue(?string $value): void;
}

if (!interface_exists(\Sylius\Component\Product\Model\ProductOptionValueTranslationInterface::class, false)) {
    class_alias(ProductOptionValueTranslationInterface::class, \Sylius\Component\Product\Model\ProductOptionValueTranslationInterface::class);
}
