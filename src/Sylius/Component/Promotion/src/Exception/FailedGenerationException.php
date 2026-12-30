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

namespace Sylius\Promotion\Exception;

use Sylius\Promotion\Generator\ReadablePromotionCouponGeneratorInstructionInterface;

final class FailedGenerationException extends \InvalidArgumentException
{
    public function __construct(
        ReadablePromotionCouponGeneratorInstructionInterface $instruction,
        int $exceptionCode = 0,
        ?\Exception $previousException = null,
    ) {
        $message = sprintf(
            'Invalid coupon code length or coupons amount. It is not possible to generate %d unique coupons with %d code length',
            $instruction->getAmount(),
            $instruction->getCodeLength(),
        );

        parent::__construct($message, $exceptionCode, $previousException);
    }
}

if (!class_exists(\Sylius\Component\Promotion\Exception\FailedGenerationException::class, false)) {
    class_alias(FailedGenerationException::class, \Sylius\Component\Promotion\Exception\FailedGenerationException::class);
}
