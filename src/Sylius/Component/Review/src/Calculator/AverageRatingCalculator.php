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
use Sylius\Review\Model\ReviewInterface;

class AverageRatingCalculator implements ReviewableRatingCalculatorInterface
{
    public function calculate(ReviewableInterface $reviewable): float
    {
        $sum = 0;
        $reviewsNumber = 0;
        $reviews = $reviewable->getReviews();

        /** @var ReviewInterface $review */
        foreach ($reviews as $review) {
            if (ReviewInterface::STATUS_ACCEPTED === $review->getStatus()) {
                ++$reviewsNumber;

                $sum += $review->getRating();
            }
        }

        return 0 !== $reviewsNumber ? $sum / $reviewsNumber : 0;
    }
}

if (!class_exists(\Sylius\Component\Review\Calculator\AverageRatingCalculator::class, false)) {
    class_alias(AverageRatingCalculator::class, \Sylius\Component\Review\Calculator\AverageRatingCalculator::class);
}
