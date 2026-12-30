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

namespace Sylius\Taxonomy\Doctrine\ORM;

use Gedmo\Tree\Entity\Repository\NestedTreeRepository;
use Sylius\Taxonomy\Model\TaxonInterface;
use Sylius\Taxonomy\Repository\TaxonTreeRepositoryInterface;

class TaxonTreeRepository implements TaxonTreeRepositoryInterface
{
    /**
     * @param NestedTreeRepository<TaxonInterface> $nestedTreeRepository
     */
    public function __construct(
        private NestedTreeRepository $nestedTreeRepository,
    ) {
    }

    public function children(?object $node = null, bool $direct = false, array|string|null $sortByField = null, array|string $direction = 'ASC', bool $includeNode = false): array|null
    {
        return $this->nestedTreeRepository->children($node, $direct, $sortByField, $direction, $includeNode);
    }
}

if (!class_exists(\Sylius\Bundle\TaxonomyBundle\Repository\TaxonTreeRepository::class, false)) {
    class_alias(TaxonTreeRepository::class, \Sylius\Bundle\TaxonomyBundle\Repository\TaxonTreeRepository::class);
}
