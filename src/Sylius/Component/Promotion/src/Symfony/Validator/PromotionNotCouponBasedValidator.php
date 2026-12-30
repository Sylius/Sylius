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

use Sylius\Promotion\Model\PromotionCouponInterface;
use Sylius\Promotion\Symfony\Validator\Constraints\PromotionNotCouponBased;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

final class PromotionNotCouponBasedValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (null === $value) {
            return;
        }

        if (!$constraint instanceof PromotionNotCouponBased) {
            throw new UnexpectedTypeException($constraint, PromotionNotCouponBased::class);
        }

        if (!$value instanceof PromotionCouponInterface) {
            throw new UnexpectedValueException($value, PromotionCouponInterface::class);
        }

        $promotion = $value->getPromotion();
        if (null === $promotion) {
            return;
        }

        if (!$promotion->isCouponBased()) {
            $this->context
                ->buildViolation($constraint->message)
                ->atPath('promotion')
                ->addViolation()
            ;
        }
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Validator\PromotionNotCouponBasedValidator::class, false)) {
    class_alias(PromotionNotCouponBasedValidator::class, \Sylius\Bundle\PromotionBundle\Validator\PromotionNotCouponBasedValidator::class);
}
