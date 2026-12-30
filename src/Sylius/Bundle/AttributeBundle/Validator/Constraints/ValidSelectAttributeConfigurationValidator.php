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

namespace Sylius\Bundle\AttributeBundle\Validator\Constraints;

class_exists(\Sylius\Attribute\Symfony\Validator\Constraints\ValidSelectAttributeConfigurationValidator::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Attribute\Symfony\Validator\Constraints\ValidSelectAttributeConfigurationValidator" instead. */
    final class ValidSelectAttributeConfigurationValidator extends \Sylius\Attribute\Symfony\Validator\Constraints\ValidSelectAttributeConfigurationValidator
    {
    }
}
