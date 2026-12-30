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

namespace Sylius\Bundle\ShippingBundle\Doctrine\ORM;

class_exists(\Sylius\Shipping\Doctrine\ORM\ShippingMethodRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Shipping\Doctrine\ORM\ShippingMethodRepository" instead.
     *
     * @template T of \Sylius\Shipping\Model\ShippingMethodInterface
     *
     * @extends \Sylius\Shipping\Doctrine\ORM\ShippingMethodRepository<T>
     */
    class ShippingMethodRepository extends \Sylius\Shipping\Doctrine\ORM\ShippingMethodRepository
    {
    }
}
