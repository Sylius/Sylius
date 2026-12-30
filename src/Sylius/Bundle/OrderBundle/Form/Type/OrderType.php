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

namespace Sylius\Bundle\OrderBundle\Form\Type;

class_exists(\Sylius\Order\Symfony\Form\Type\OrderType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Order\Symfony\Form\Type\OrderType" instead. */
    final class OrderType extends \Sylius\Order\Symfony\Form\Type\OrderType
    {
    }
}
