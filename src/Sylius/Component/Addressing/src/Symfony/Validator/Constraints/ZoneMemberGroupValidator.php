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

use Sylius\Addressing\Model\ZoneMemberInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

final class ZoneMemberGroupValidator extends ConstraintValidator
{
    /** @param array<string, array<array-key, string>> $validationGroups */
    public function __construct(private readonly array $validationGroups)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ZoneMemberGroup) {
            throw new UnexpectedTypeException($constraint, ZoneMemberGroup::class);
        }

        if (!$value instanceof ZoneMemberInterface) {
            throw new UnexpectedValueException($value, ZoneMemberInterface::class);
        }

        /** @var string[] $groups */
        $groups = $this->validationGroups[$value->getBelongsTo()?->getType()] ?? $constraint->groups;
        $validator = $this->context->getValidator()->inContext($this->context);
        $validator->validate(value: $value, groups: $groups);
    }
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneMemberGroupValidator::class, false)) {
    class_alias(ZoneMemberGroupValidator::class, \Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneMemberGroupValidator::class);
}
