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

namespace Sylius\Bundle\CoreBundle\Doctrine\ORM;

class_exists(\Sylius\Core\Doctrine\ORM\ProductOptionRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Doctrine\ORM\ProductOptionRepository" instead.
     *
     * @template T of \Sylius\Component\Product\Model\ProductOptionInterface
     *
     * @extends \Sylius\Core\Doctrine\ORM\ProductOptionRepository<T>
     */
    class ProductOptionRepository extends \Sylius\Core\Doctrine\ORM\ProductOptionRepository
    {
    }
}
