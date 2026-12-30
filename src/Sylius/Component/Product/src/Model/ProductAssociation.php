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

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Sylius\Resource\Model\TimestampableTrait;

class ProductAssociation implements ProductAssociationInterface
{
    use TimestampableTrait;

    /** @var mixed */
    protected $id;

    /** @var ProductAssociationTypeInterface|null */
    protected $type;

    /** @var ProductInterface|null */
    protected $owner;

    /** @var Collection<array-key, ProductInterface> */
    protected $associatedProducts;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
        $this->associatedProducts = new ArrayCollection();
    }

    public function getId()
    {
        return $this->id;
    }

    public function getType(): ?ProductAssociationTypeInterface
    {
        return $this->type;
    }

    public function setType(?ProductAssociationTypeInterface $type): void
    {
        $this->type = $type;
    }

    public function getOwner(): ?ProductInterface
    {
        return $this->owner;
    }

    public function setOwner(?ProductInterface $owner): void
    {
        $this->owner = $owner;
    }

    public function getAssociatedProducts(): Collection
    {
        return $this->associatedProducts;
    }

    public function hasAssociatedProduct(ProductInterface $product): bool
    {
        return $this->associatedProducts->contains($product);
    }

    public function addAssociatedProduct(ProductInterface $product): void
    {
        if (!$this->hasAssociatedProduct($product)) {
            $this->associatedProducts->add($product);
        }
    }

    public function removeAssociatedProduct(ProductInterface $product): void
    {
        if ($this->hasAssociatedProduct($product)) {
            $this->associatedProducts->removeElement($product);
        }
    }

    public function clearAssociatedProducts(): void
    {
        $this->associatedProducts->clear();
    }
}

if (!class_exists(\Sylius\Component\Product\Model\ProductAssociation::class, false)) {
    class_alias(ProductAssociation::class, \Sylius\Component\Product\Model\ProductAssociation::class);
}
