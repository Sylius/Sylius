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

namespace Sylius\Promotion\Criteria;

use Doctrine\ORM\QueryBuilder;
use Sylius\Promotion\Model\CatalogPromotionInterface;

interface CriteriaInterface
{
    public function filterQueryBuilder(QueryBuilder $queryBuilder): QueryBuilder;

    public function verify(CatalogPromotionInterface $catalogPromotion): bool;
}

if (!interface_exists(\Sylius\Bundle\PromotionBundle\Criteria\CriteriaInterface::class, false)) {
    class_alias(CriteriaInterface::class, \Sylius\Bundle\PromotionBundle\Criteria\CriteriaInterface::class);
}
