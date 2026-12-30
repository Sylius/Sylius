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

namespace Sylius\Core\Promotion\Filter;

use Sylius\Core\Model\OrderItemInterface;

interface FilterInterface
{
    /**
     * @param OrderItemInterface[] $items
     * @param array<string, mixed> $configuration
     *
     * @return OrderItemInterface[]
     */
    public function filter(array $items, array $configuration): array;
}

if (!interface_exists(\Sylius\Component\Core\Promotion\Filter\FilterInterface::class, false)) {
    class_alias(FilterInterface::class, \Sylius\Component\Core\Promotion\Filter\FilterInterface::class);
}
