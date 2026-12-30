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

namespace Sylius\Core\Symfony\Checkout;

use Sylius\Core\Model\OrderInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

interface CheckoutStateUrlGeneratorInterface extends UrlGeneratorInterface
{
    /** @param array<string, mixed> $parameters */
    public function generateForOrderCheckoutState(
        OrderInterface $order,
        array $parameters = [],
        int $referenceType = self::ABSOLUTE_PATH,
    ): string;

    /** @param array<string, mixed> $parameters */
    public function generateForCart(array $parameters = [], int $referenceType = self::ABSOLUTE_PATH): string;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Checkout\CheckoutStateUrlGeneratorInterface::class, false)) {
    class_alias(CheckoutStateUrlGeneratorInterface::class, \Sylius\Bundle\CoreBundle\Checkout\CheckoutStateUrlGeneratorInterface::class);
}
