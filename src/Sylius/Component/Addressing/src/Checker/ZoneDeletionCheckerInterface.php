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

namespace Sylius\Addressing\Checker;

use Sylius\Addressing\Model\ZoneInterface;

interface ZoneDeletionCheckerInterface
{
    public function isDeletable(ZoneInterface $zone): bool;
}

if (!interface_exists(\Sylius\Component\Addressing\Checker\ZoneDeletionCheckerInterface::class, false)) {
    class_alias(ZoneDeletionCheckerInterface::class, \Sylius\Component\Addressing\Checker\ZoneDeletionCheckerInterface::class);
}
