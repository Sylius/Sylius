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

final class Positioner implements PositionerInterface
{
    public function updatePosition(PositionAwareInterface $positionAwareObject, int $newPosition, int $maxPosition): void
    {
        if (!$this->hasPositionChanged($positionAwareObject, $newPosition)) {
            return;
        }

        if ($newPosition >= $maxPosition) {
            $newPosition = -1;
        }

        $positionAwareObject->setPosition($newPosition);
    }

    public function hasPositionChanged(PositionAwareInterface $positionAwareObject, int $newPosition): bool
    {
        return $positionAwareObject->getPosition() !== $newPosition;
    }
}

if (!class_exists(\Sylius\Component\Core\Positioner\Positioner::class, false)) {
    class_alias(Positioner::class, \Sylius\Component\Core\Positioner\Positioner::class);
}
