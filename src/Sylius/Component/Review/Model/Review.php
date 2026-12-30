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

namespace Sylius\Component\Review\Model;

class_exists(\Sylius\Review\Model\Review::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Review\Model\Review" instead. */
    class Review extends \Sylius\Review\Model\Review
    {
    }
}
