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

class ProductTaxon implements ProductTaxonInterface
{
    /** @var mixed */
    protected $id;

    /** @var ProductInterface|null */
    protected $product;

    /** @var TaxonInterface|null */
    protected $taxon;

    /** @var int|null */
    protected $position;

    public function getId()
    {
        return $this->id;
    }

    public function getProduct(): ?ProductInterface
    {
        return $this->product;
    }

    public function setProduct(?ProductInterface $product): void
    {
        $this->product = $product;
    }

    public function getTaxon(): ?TaxonInterface
    {
        return $this->taxon;
    }

    public function setTaxon(?TaxonInterface $taxon): void
    {
        $this->taxon = $taxon;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(?int $position): void
    {
        $this->position = $position;
    }
}

if (!class_exists(\Sylius\Component\Core\Model\ProductTaxon::class, false)) {
    class_alias(ProductTaxon::class, \Sylius\Component\Core\Model\ProductTaxon::class);
}
