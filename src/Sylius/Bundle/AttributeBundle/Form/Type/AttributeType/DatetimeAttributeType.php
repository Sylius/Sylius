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

namespace Sylius\Bundle\AttributeBundle\Form\Type\AttributeType;

class_exists(\Sylius\Attribute\Symfony\Form\Type\AttributeType\DatetimeAttributeType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Attribute\Symfony\Form\Type\AttributeType\DatetimeAttributeType" instead. */
    final class DatetimeAttributeType extends \Sylius\Attribute\Symfony\Form\Type\AttributeType\DatetimeAttributeType
    {
    }
}
