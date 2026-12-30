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

use Sylius\Resource\Model\AbstractTranslation;

class ProductOptionValueTranslation extends AbstractTranslation implements ProductOptionValueTranslationInterface
{
    /** @var mixed */
    protected $id;

    /** @var string|null */
    protected $value;

    public function getId()
    {
        return $this->id;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): void
    {
        $this->value = $value;
    }
}

if (!class_exists(\Sylius\Component\Product\Model\ProductOptionValueTranslation::class, false)) {
    class_alias(ProductOptionValueTranslation::class, \Sylius\Component\Product\Model\ProductOptionValueTranslation::class);
}
