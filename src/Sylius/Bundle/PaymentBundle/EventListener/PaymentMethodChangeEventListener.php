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

namespace Sylius\Bundle\PaymentBundle\EventListener;

class_exists(\Sylius\Payment\Doctrine\ORM\EventListener\PaymentMethodChangeEventListener::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Doctrine\ORM\EventListener\PaymentMethodChangeEventListener" instead. */
    final class PaymentMethodChangeEventListener extends \Sylius\Payment\Doctrine\ORM\EventListener\PaymentMethodChangeEventListener
    {
    }
}
