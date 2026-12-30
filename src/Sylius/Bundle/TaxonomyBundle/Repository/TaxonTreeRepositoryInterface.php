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

namespace Sylius\Bundle\TaxonomyBundle\Repository;

interface_exists(\Sylius\Taxonomy\Repository\TaxonTreeRepositoryInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Taxonomy\Repository\TaxonTreeRepositoryInterface" instead. */
    interface TaxonTreeRepositoryInterface extends \Sylius\Taxonomy\Repository\TaxonTreeRepositoryInterface
    {
    }
}
