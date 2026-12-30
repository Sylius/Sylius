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

namespace Sylius\Component\Taxonomy\Repository;

interface_exists(\Sylius\Taxonomy\Repository\TaxonRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Taxonomy\Repository\TaxonRepositoryInterface" instead.
     *
     * @template T of \Sylius\Taxonomy\Model\TaxonInterface
     *
     * @extends \Sylius\Taxonomy\Repository\TaxonRepositoryInterface<T>
     */
    interface TaxonRepositoryInterface extends \Sylius\Taxonomy\Repository\TaxonRepositoryInterface
    {
    }
}
