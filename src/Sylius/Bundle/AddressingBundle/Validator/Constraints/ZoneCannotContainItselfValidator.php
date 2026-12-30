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

namespace Sylius\Bundle\AddressingBundle\Validator\Constraints;

class_exists(\Sylius\Addressing\Symfony\Validator\Constraints\ZoneCannotContainItselfValidator::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Addressing\Symfony\Validator\Constraints\ZoneCannotContainItselfValidator" instead. */
    final class ZoneCannotContainItselfValidator extends \Sylius\Addressing\Symfony\Validator\Constraints\ZoneCannotContainItselfValidator
    {
    }
}
