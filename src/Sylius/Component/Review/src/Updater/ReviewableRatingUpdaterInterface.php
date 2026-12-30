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

use Sylius\Review\Model\ReviewableInterface;
use Sylius\Review\Model\ReviewInterface;

interface ReviewableRatingUpdaterInterface
{
    public function update(ReviewableInterface $reviewSubject): void;

    /**
     * @deprecated since Sylius 2.2, will be removed in Sylius 3.0. Use state machine mechanism implemented by Symfony Workflow instead.
     */
    public function updateFromReview(ReviewInterface $review): void;
}

if (!interface_exists(\Sylius\Bundle\ReviewBundle\Updater\ReviewableRatingUpdaterInterface::class, false)) {
    class_alias(ReviewableRatingUpdaterInterface::class, \Sylius\Bundle\ReviewBundle\Updater\ReviewableRatingUpdaterInterface::class);
}
