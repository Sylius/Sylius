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

namespace Sylius\Core\Provider;

use Sylius\Component\Addressing\Model\ZoneInterface;
use Sylius\Core\Model\OrderInterface;

interface ZoneProviderInterface
{
    public function getZone(OrderInterface $order): ?ZoneInterface;
}

if (!interface_exists(\Sylius\Component\Core\Provider\ZoneProviderInterface::class, false)) {
    class_alias(ZoneProviderInterface::class, \Sylius\Component\Core\Provider\ZoneProviderInterface::class);
}
