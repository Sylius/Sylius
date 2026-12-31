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

namespace Tests\Sylius\Abstraction\LegacyNames\Fixtures;

/** The classes of the fixtures, as if they had moved from the "Legacy" namespace */
const NAMES = [
    'Legacy\\Model\\ThingInterface' => Model\ThingInterface::class,
    'Legacy\\Model\\Thing' => Model\Thing::class,
    'Legacy\\ThingMessage' => ThingMessage::class,
    'Legacy\\AsThing' => AsThing::class,
    'Legacy\\ThingType' => ThingType::class,
];

foreach (NAMES as $legacyName => $name) {
    if (!class_exists($legacyName, false) && !interface_exists($legacyName, false)) {
        class_alias($name, $legacyName);
    }
}
