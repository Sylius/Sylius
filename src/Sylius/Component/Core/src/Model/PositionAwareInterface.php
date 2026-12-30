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

namespace Sylius\Core\Model;

interface PositionAwareInterface
{
    public function getPosition(): ?int;

    public function setPosition(?int $position): void;
}

if (!interface_exists(\Sylius\Component\Core\Model\PositionAwareInterface::class, false)) {
    class_alias(PositionAwareInterface::class, \Sylius\Component\Core\Model\PositionAwareInterface::class);
}
