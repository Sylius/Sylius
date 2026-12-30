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

use Sylius\Addressing\Model\ZoneInterface;
use Sylius\Addressing\Model\ZoneMemberInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Webmozart\Assert\Assert;

final class ZoneCannotContainItselfValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if ($value === null) {
            return;
        }

        /** @var ZoneCannotContainItself $constraint */
        Assert::isInstanceOf($constraint, ZoneCannotContainItself::class);

        /** @var ZoneMemberInterface $zoneMember */
        foreach ($value as $zoneMember) {
            $zone = $zoneMember->getBelongsTo();

            if ($zone->getType() !== ZoneInterface::TYPE_ZONE) {
                continue;
            }

            if ($zoneMember->getCode() === $zone->getCode()) {
                $this->context->addViolation($constraint->message);
            }
        }
    }
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneCannotContainItselfValidator::class, false)) {
    class_alias(ZoneCannotContainItselfValidator::class, \Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneCannotContainItselfValidator::class);
}
