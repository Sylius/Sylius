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

namespace Sylius\Core\Distributor;

interface ProportionalIntegerDistributorInterface
{
    /**
     * @param array<array-key, int> $integers
     *
     * @return array<array-key, int>
     */
    public function distribute(array $integers, int $amount): array;
}

if (!interface_exists(\Sylius\Component\Core\Distributor\ProportionalIntegerDistributorInterface::class, false)) {
    class_alias(ProportionalIntegerDistributorInterface::class, \Sylius\Component\Core\Distributor\ProportionalIntegerDistributorInterface::class);
}
