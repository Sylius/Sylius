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

use Doctrine\Common\Collections\Collection;

interface ProductTaxonsAwareInterface
{
    /**
     * @return Collection<array-key, ProductTaxonInterface>
     */
    public function getProductTaxons(): Collection;

    public function hasProductTaxon(ProductTaxonInterface $productTaxon): bool;

    public function addProductTaxon(ProductTaxonInterface $productTaxon): void;

    public function removeProductTaxon(ProductTaxonInterface $productTaxon): void;

    /**
     * @return Collection<array-key, TaxonInterface>
     */
    public function getTaxons(): Collection;

    public function hasTaxon(TaxonInterface $taxon): bool;
}

if (!interface_exists(\Sylius\Component\Core\Model\ProductTaxonsAwareInterface::class, false)) {
    class_alias(ProductTaxonsAwareInterface::class, \Sylius\Component\Core\Model\ProductTaxonsAwareInterface::class);
}
