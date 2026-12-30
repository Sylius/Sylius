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

namespace Sylius\Addressing\Factory;

use Sylius\Addressing\Model\ZoneInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of ZoneInterface
 *
 * @extends FactoryInterface<T>
 */
interface ZoneFactoryInterface extends FactoryInterface
{
    public function createTyped(string $type): ZoneInterface;

    /** @param array<string> $membersCodes */
    public function createWithMembers(array $membersCodes): ZoneInterface;
}

if (!interface_exists(\Sylius\Component\Addressing\Factory\ZoneFactoryInterface::class, false)) {
    class_alias(ZoneFactoryInterface::class, \Sylius\Component\Addressing\Factory\ZoneFactoryInterface::class);
}
