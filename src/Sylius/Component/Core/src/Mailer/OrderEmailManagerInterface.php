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

namespace Sylius\Core\Mailer;

use Sylius\Core\Model\OrderInterface;

interface OrderEmailManagerInterface
{
    public function sendConfirmationEmail(OrderInterface $order): void;

    public function resendConfirmationEmail(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Mailer\OrderEmailManagerInterface::class, false)) {
    class_alias(OrderEmailManagerInterface::class, \Sylius\Bundle\CoreBundle\Mailer\OrderEmailManagerInterface::class);
}
