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

namespace Sylius\Addressing\Symfony\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
final class ZoneMemberGroup extends Constraint
{
    public function validatedBy(): string
    {
        return 'sylius_zone_member_group';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneMemberGroup::class, false)) {
    class_alias(ZoneMemberGroup::class, \Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneMemberGroup::class);
}
