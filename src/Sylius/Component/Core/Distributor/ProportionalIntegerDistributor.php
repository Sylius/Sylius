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

namespace Sylius\Component\Core\Distributor;

class_exists(\Sylius\Core\Distributor\ProportionalIntegerDistributor::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Distributor\ProportionalIntegerDistributor" instead. */
    final class ProportionalIntegerDistributor extends \Sylius\Core\Distributor\ProportionalIntegerDistributor
    {
    }
}
