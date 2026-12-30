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

use Doctrine\Common\Collections\Collection;
use Sylius\Resource\Model\CodeAwareInterface;
use Sylius\Resource\Model\ResourceInterface;
use Sylius\Resource\Model\TimestampableInterface;
use Sylius\Resource\Model\TranslatableInterface;
use Sylius\Resource\Model\TranslationInterface;

interface ProductOptionInterface extends
    ResourceInterface,
    CodeAwareInterface,
    TimestampableInterface,
    TranslatableInterface
{
    public function getName(): ?string;

    public function setName(?string $name): void;

    public function getPosition(): ?int;

    public function setPosition(?int $position): void;

    /**
     * @return Collection<array-key, ProductOptionValueInterface>
     */
    public function getValues(): Collection;

    public function addValue(ProductOptionValueInterface $optionValue): void;

    public function removeValue(ProductOptionValueInterface $optionValue): void;

    public function hasValue(ProductOptionValueInterface $optionValue): bool;

    /**
     * @return ProductOptionTranslationInterface
     */
    public function getTranslation(?string $locale = null): TranslationInterface;
}

if (!interface_exists(\Sylius\Component\Product\Model\ProductOptionInterface::class, false)) {
    class_alias(ProductOptionInterface::class, \Sylius\Component\Product\Model\ProductOptionInterface::class);
}
