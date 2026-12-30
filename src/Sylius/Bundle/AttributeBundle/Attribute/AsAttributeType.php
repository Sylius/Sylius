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

namespace Sylius\Bundle\AttributeBundle\Attribute;

class_exists(\Sylius\Attribute\Attribute\AsAttributeType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Attribute\Attribute\AsAttributeType" instead. */
    final class AsAttributeType extends \Sylius\Attribute\Attribute\AsAttributeType
    {
    }
}
