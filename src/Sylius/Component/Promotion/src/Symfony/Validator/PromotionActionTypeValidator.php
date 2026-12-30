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

use Sylius\Promotion\Model\PromotionActionInterface;
use Sylius\Promotion\Symfony\Validator\Constraints\PromotionActionType;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

final class PromotionActionTypeValidator extends ConstraintValidator
{
    /** @param array<string, string> $actionTypes */
    public function __construct(private array $actionTypes)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof PromotionActionType) {
            throw new UnexpectedTypeException($constraint, PromotionActionType::class);
        }

        if (!$value instanceof PromotionActionInterface) {
            throw new UnexpectedValueException($value, PromotionActionInterface::class);
        }

        if (!array_key_exists($value->getType(), $this->actionTypes)) {
            $this->context->buildViolation($constraint->invalidTypeMessage)
                ->setParameter('{{ available_action_types }}', implode(', ', array_keys($this->actionTypes)))
                ->atPath('type')
                ->addViolation();
        }
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Validator\PromotionActionTypeValidator::class, false)) {
    class_alias(PromotionActionTypeValidator::class, \Sylius\Bundle\PromotionBundle\Validator\PromotionActionTypeValidator::class);
}
