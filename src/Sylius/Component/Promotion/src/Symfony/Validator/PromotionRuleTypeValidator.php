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
use Sylius\Promotion\Symfony\Validator\Constraints\PromotionRuleType;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

final class PromotionRuleTypeValidator extends ConstraintValidator
{
    /** @param array<string, string> $ruleTypes */
    public function __construct(private array $ruleTypes)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof PromotionRuleType) {
            throw new UnexpectedTypeException($constraint, PromotionRuleType::class);
        }

        if (!$value instanceof PromotionRuleInterface) {
            throw new UnexpectedValueException($value, PromotionRuleInterface::class);
        }

        if (!array_key_exists($value->getType(), $this->ruleTypes)) {
            $this->context->buildViolation($constraint->invalidTypeMessage)
                ->setParameter('{{ available_rule_types }}', implode(', ', array_keys($this->ruleTypes)))
                ->atPath('type')
                ->addViolation();
        }
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Validator\PromotionRuleTypeValidator::class, false)) {
    class_alias(PromotionRuleTypeValidator::class, \Sylius\Bundle\PromotionBundle\Validator\PromotionRuleTypeValidator::class);
}
