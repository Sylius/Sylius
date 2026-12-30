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

namespace Sylius\Bundle\TaxationBundle\Doctrine\ORM;

class_exists(\Sylius\Taxation\Doctrine\ORM\TaxCategoryRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Taxation\Doctrine\ORM\TaxCategoryRepository" instead.
     *
     * @template T of \Sylius\Taxation\Model\TaxCategoryInterface
     *
     * @extends \Sylius\Taxation\Doctrine\ORM\TaxCategoryRepository<T>
     */
    class TaxCategoryRepository extends \Sylius\Taxation\Doctrine\ORM\TaxCategoryRepository
    {
    }
}
