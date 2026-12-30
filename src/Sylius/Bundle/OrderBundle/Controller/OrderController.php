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

namespace Sylius\Bundle\OrderBundle\Controller;

class_exists(\Sylius\Order\Symfony\Controller\OrderController::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Order\Symfony\Controller\OrderController" instead. */
    class OrderController extends \Sylius\Order\Symfony\Controller\OrderController
    {
    }
}
