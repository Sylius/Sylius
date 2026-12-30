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

namespace Sylius\Bundle\PaymentBundle\Form\Type;

class_exists(\Sylius\Payment\Symfony\Form\Type\PaymentMethodTranslationType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Symfony\Form\Type\PaymentMethodTranslationType" instead. */
    final class PaymentMethodTranslationType extends \Sylius\Payment\Symfony\Form\Type\PaymentMethodTranslationType
    {
    }
}
