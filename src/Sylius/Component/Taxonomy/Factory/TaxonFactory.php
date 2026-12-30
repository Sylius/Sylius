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

namespace Sylius\Component\Taxonomy\Factory;

class_exists(\Sylius\Taxonomy\Factory\TaxonFactory::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Taxonomy\Factory\TaxonFactory" instead.
     *
     * @template T of \Sylius\Taxonomy\Model\TaxonInterface
     *
     * @extends \Sylius\Taxonomy\Factory\TaxonFactory<T>
     */
    final class TaxonFactory extends \Sylius\Taxonomy\Factory\TaxonFactory
    {
    }
}
