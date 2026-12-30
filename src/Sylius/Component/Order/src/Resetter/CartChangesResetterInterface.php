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

namespace Sylius\Order\Resetter;

use Sylius\Order\Model\OrderInterface;

interface CartChangesResetterInterface
{
    public function resetChanges(OrderInterface $cart): void;
}

if (!interface_exists(\Sylius\Bundle\OrderBundle\Resetter\CartChangesResetterInterface::class, false)) {
    class_alias(CartChangesResetterInterface::class, \Sylius\Bundle\OrderBundle\Resetter\CartChangesResetterInterface::class);
}
