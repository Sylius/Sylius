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

namespace Sylius\Core\Positioner;

use Sylius\Core\Model\PositionAwareInterface;

interface PositionerInterface
{
    public function updatePosition(PositionAwareInterface $positionAwareObject, int $newPosition, int $maxPosition): void;

    public function hasPositionChanged(PositionAwareInterface $positionAwareObject, int $newPosition): bool;
}

if (!interface_exists(\Sylius\Component\Core\Positioner\PositionerInterface::class, false)) {
    class_alias(PositionerInterface::class, \Sylius\Component\Core\Positioner\PositionerInterface::class);
}
