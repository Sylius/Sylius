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

interface IntegerDistributorInterface
{
    /**
     * @return int[]
     *
     * @throws \InvalidArgumentException
     */
    public function distribute(float $amount, int $numberOfTargets): array;
}

if (!interface_exists(\Sylius\Component\Core\Distributor\IntegerDistributorInterface::class, false)) {
    class_alias(IntegerDistributorInterface::class, \Sylius\Component\Core\Distributor\IntegerDistributorInterface::class);
}
