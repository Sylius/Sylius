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

namespace Sylius\Core\Command;

class ResendOrderConfirmationEmail
{
    public function __construct(
        public readonly string $orderTokenValue,
    ) {
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Command\ResendOrderConfirmationEmail::class, false)) {
    class_alias(ResendOrderConfirmationEmail::class, \Sylius\Bundle\CoreBundle\Command\ResendOrderConfirmationEmail::class);
}
