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

namespace Sylius\Taxonomy\Factory;

use Sylius\Resource\Factory\FactoryInterface;
use Sylius\Taxonomy\Model\TaxonInterface;

/**
 * @template T of TaxonInterface
 *
 * @extends FactoryInterface<T>
 */
interface TaxonFactoryInterface extends FactoryInterface
{
    public function createForParent(TaxonInterface $parent): TaxonInterface;
}

if (!interface_exists(\Sylius\Component\Taxonomy\Factory\TaxonFactoryInterface::class, false)) {
    class_alias(TaxonFactoryInterface::class, \Sylius\Component\Taxonomy\Factory\TaxonFactoryInterface::class);
}
