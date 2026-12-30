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

namespace Sylius\Core\Model;

use Sylius\Component\Product\Model\ProductTranslationInterface as BaseProductTranslationInterface;

interface ProductTranslationInterface extends BaseProductTranslationInterface
{
    public function getShortDescription(): ?string;

    public function setShortDescription(?string $shortDescription): void;
}

if (!interface_exists(\Sylius\Component\Core\Model\ProductTranslationInterface::class, false)) {
    class_alias(ProductTranslationInterface::class, \Sylius\Component\Core\Model\ProductTranslationInterface::class);
}
