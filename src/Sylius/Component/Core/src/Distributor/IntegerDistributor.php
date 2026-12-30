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

use Webmozart\Assert\Assert;

final class IntegerDistributor implements IntegerDistributorInterface
{
    /** @return int[] */
    public function distribute(float $amount, int $numberOfTargets): array
    {
        Assert::true((1 <= $numberOfTargets), 'Number of targets must be bigger than 0.');

        $sign = $amount < 0 ? -1 : 1;
        $amount = abs($amount);

        $low = (int) ($amount / $numberOfTargets);
        $high = $low + 1;

        $remainder = $amount % $numberOfTargets;
        $result = [];

        for ($i = 0; $i < $remainder; ++$i) {
            $result[] = $high * $sign;
        }

        for ($i = $remainder; $i < $numberOfTargets; ++$i) {
            $result[] = $low * $sign;
        }

        return $result;
    }
}

if (!class_exists(\Sylius\Component\Core\Distributor\IntegerDistributor::class, false)) {
    class_alias(IntegerDistributor::class, \Sylius\Component\Core\Distributor\IntegerDistributor::class);
}
