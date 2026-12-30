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

namespace Sylius\Component\Attribute\AttributeType;

class_exists(\Sylius\Attribute\AttributeType\DatetimeAttributeType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Attribute\AttributeType\DatetimeAttributeType" instead. */
    final class DatetimeAttributeType extends \Sylius\Attribute\AttributeType\DatetimeAttributeType
    {
    }
}
