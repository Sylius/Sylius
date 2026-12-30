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

namespace Sylius\Review\Calculator;

use Sylius\Review\Model\ReviewableInterface;

interface ReviewableRatingCalculatorInterface
{
    public function calculate(ReviewableInterface $reviewable): float;
}

if (!interface_exists(\Sylius\Component\Review\Calculator\ReviewableRatingCalculatorInterface::class, false)) {
    class_alias(ReviewableRatingCalculatorInterface::class, \Sylius\Component\Review\Calculator\ReviewableRatingCalculatorInterface::class);
}
