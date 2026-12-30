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

class ProductAssociationTypeTranslation extends AbstractTranslation implements ProductAssociationTypeTranslationInterface
{
    /** @var mixed */
    protected $id;

    /** @var string|null */
    protected $name;

    public function getId()
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}

if (!class_exists(\Sylius\Component\Product\Model\ProductAssociationTypeTranslation::class, false)) {
    class_alias(ProductAssociationTypeTranslation::class, \Sylius\Component\Product\Model\ProductAssociationTypeTranslation::class);
}
