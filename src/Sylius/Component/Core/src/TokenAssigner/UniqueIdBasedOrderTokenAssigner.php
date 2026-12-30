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

namespace Sylius\Core\TokenAssigner;

use Sylius\Core\Model\OrderInterface;
use Sylius\Resource\Generator\RandomnessGeneratorInterface;

final class UniqueIdBasedOrderTokenAssigner implements OrderTokenAssignerInterface
{
    public function __construct(
        private RandomnessGeneratorInterface $generator,
        private int $tokenLength = 64,
    ) {
    }

    public function assignTokenValue(OrderInterface $order): void
    {
        $order->setTokenValue($this->generator->generateUriSafeString($this->tokenLength));
    }

    public function assignTokenValueIfNotSet(OrderInterface $order): void
    {
        if (null === $order->getTokenValue()) {
            $this->assignTokenValue($order);
        }
    }
}

if (!class_exists(\Sylius\Component\Core\TokenAssigner\UniqueIdBasedOrderTokenAssigner::class, false)) {
    class_alias(UniqueIdBasedOrderTokenAssigner::class, \Sylius\Component\Core\TokenAssigner\UniqueIdBasedOrderTokenAssigner::class);
}
