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

use Sylius\Resource\Model\ResourceInterface;

interface ProductTaxonInterface extends ResourceInterface, PositionAwareInterface
{
    public function getProduct(): ?ProductInterface;

    public function setProduct(?ProductInterface $product): void;

    public function getTaxon(): ?TaxonInterface;

    public function setTaxon(?TaxonInterface $taxon): void;
}

if (!interface_exists(\Sylius\Component\Core\Model\ProductTaxonInterface::class, false)) {
    class_alias(ProductTaxonInterface::class, \Sylius\Component\Core\Model\ProductTaxonInterface::class);
}
