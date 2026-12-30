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

namespace Sylius\Bundle\PromotionBundle\Doctrine\ORM;

class_exists(\Sylius\Promotion\Doctrine\ORM\CatalogPromotionRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Promotion\Doctrine\ORM\CatalogPromotionRepository" instead.
     *
     * @template T of \Sylius\Promotion\Model\CatalogPromotionInterface
     *
     * @extends \Sylius\Promotion\Doctrine\ORM\CatalogPromotionRepository<T>
     */
    class CatalogPromotionRepository extends \Sylius\Promotion\Doctrine\ORM\CatalogPromotionRepository
    {
    }
}
