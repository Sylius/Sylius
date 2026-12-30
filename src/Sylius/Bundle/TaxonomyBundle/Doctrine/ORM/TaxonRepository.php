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

namespace Sylius\Bundle\TaxonomyBundle\Doctrine\ORM;

class_exists(\Sylius\Taxonomy\Doctrine\ORM\TaxonRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Taxonomy\Doctrine\ORM\TaxonRepository" instead.
     *
     * @template T of \Sylius\Taxonomy\Model\TaxonInterface
     *
     * @extends \Sylius\Taxonomy\Doctrine\ORM\TaxonRepository<T>
     */
    class TaxonRepository extends \Sylius\Taxonomy\Doctrine\ORM\TaxonRepository
    {
    }
}
