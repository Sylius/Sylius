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

namespace Sylius\Review\Updater;

use Doctrine\Persistence\ObjectManager;
use Sylius\Review\Calculator\ReviewableRatingCalculatorInterface;
use Sylius\Review\Model\ReviewableInterface;
use Sylius\Review\Model\ReviewInterface;

class AverageRatingUpdater implements ReviewableRatingUpdaterInterface
{
    public function __construct(
        private ReviewableRatingCalculatorInterface $averageRatingCalculator,
        private ObjectManager $reviewSubjectManager,
    ) {
    }

    public function update(ReviewableInterface $reviewSubject): void
    {
        $this->modifyReviewSubjectAverageRating($reviewSubject);
    }

    /**
     * @deprecated since Sylius 2.2, will be removed in Sylius 3.0. Use state machine mechanism implemented by Symfony Workflow instead.
     */
    public function updateFromReview(ReviewInterface $review): void
    {
        trigger_deprecation(
            'sylius/review-bundle',
            '2.2',
            'The "%s()" method is deprecated since Sylius 2.2 and will be removed in Sylius 3.0. Use state machine mechanism implemented by Symfony Workflow instead.',
            __METHOD__,
        );

        $this->modifyReviewSubjectAverageRating($review->getReviewSubject());
    }

    private function modifyReviewSubjectAverageRating(ReviewableInterface $reviewSubject): void
    {
        $averageRating = $this->averageRatingCalculator->calculate($reviewSubject);

        $reviewSubject->setAverageRating($averageRating);

        $this->reviewSubjectManager->flush();
    }
}

if (!class_exists(\Sylius\Bundle\ReviewBundle\Updater\AverageRatingUpdater::class, false)) {
    class_alias(AverageRatingUpdater::class, \Sylius\Bundle\ReviewBundle\Updater\AverageRatingUpdater::class);
}
