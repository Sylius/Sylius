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

namespace Sylius\Order\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsOrderProcessor
{
    public const SERVICE_TAG = 'sylius.order_processor';

    public function __construct(
        private int $priority = 0,
    ) {
    }

    public function getPriority(): int
    {
        return $this->priority;
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\Attribute\AsOrderProcessor::class, false)) {
    class_alias(AsOrderProcessor::class, \Sylius\Bundle\OrderBundle\Attribute\AsOrderProcessor::class);
}
