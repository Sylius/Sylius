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

namespace Sylius\Component\Addressing\Matcher;

class_exists(\Sylius\Addressing\Matcher\ZoneMatcher::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Addressing\Matcher\ZoneMatcher" instead. */
    final class ZoneMatcher extends \Sylius\Addressing\Matcher\ZoneMatcher
    {
    }
}
