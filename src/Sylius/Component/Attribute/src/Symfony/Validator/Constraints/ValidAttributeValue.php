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

namespace Sylius\Attribute\Symfony\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class ValidAttributeValue extends Constraint
{
    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }

    public function validatedBy(): string
    {
        return 'sylius_valid_attribute_value_validator';
    }
}

if (!class_exists(\Sylius\Bundle\AttributeBundle\Validator\Constraints\ValidAttributeValue::class, false)) {
    class_alias(ValidAttributeValue::class, \Sylius\Bundle\AttributeBundle\Validator\Constraints\ValidAttributeValue::class);
}
