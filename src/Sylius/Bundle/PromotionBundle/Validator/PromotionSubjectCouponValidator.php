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

namespace Sylius\Bundle\PromotionBundle\Validator;

class_exists(\Sylius\Promotion\Symfony\Validator\PromotionSubjectCouponValidator::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Promotion\Symfony\Validator\PromotionSubjectCouponValidator" instead. */
    final class PromotionSubjectCouponValidator extends \Sylius\Promotion\Symfony\Validator\PromotionSubjectCouponValidator
    {
    }
}
