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

namespace Sylius\Bundle\ReviewBundle\Updater;

interface_exists(\Sylius\Review\Updater\ReviewableRatingUpdaterInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Review\Updater\ReviewableRatingUpdaterInterface" instead. */
    interface ReviewableRatingUpdaterInterface extends \Sylius\Review\Updater\ReviewableRatingUpdaterInterface
    {
    }
}
