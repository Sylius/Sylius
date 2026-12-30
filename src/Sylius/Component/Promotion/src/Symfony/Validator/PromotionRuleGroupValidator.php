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

namespace Sylius\Promotion\Symfony\Validator;

use Sylius\Promotion\Model\PromotionRuleInterface;
use Sylius\Promotion\Symfony\Validator\Constraints\PromotionRuleGroup;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

final class PromotionRuleGroupValidator extends ConstraintValidator
{
    /** @param array<string, array<int, string>> $validationGroups */
    public function __construct(private array $validationGroups)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof PromotionRuleGroup) {
            throw new UnexpectedTypeException($constraint, PromotionRuleGroup::class);
        }

        if (!$value instanceof PromotionRuleInterface) {
            throw new UnexpectedValueException($value, PromotionRuleInterface::class);
        }

        /** @var string[] $groups */
        $groups = $this->validationGroups[$value->getType()] ?? $constraint->groups;
        $validator = $this->context->getValidator()->inContext($this->context);
        $validator->validate(value: $value, groups: $groups);
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Validator\PromotionRuleGroupValidator::class, false)) {
    class_alias(PromotionRuleGroupValidator::class, \Sylius\Bundle\PromotionBundle\Validator\PromotionRuleGroupValidator::class);
}
