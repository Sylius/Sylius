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

class_exists(\Sylius\Review\Model\Reviewer::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Review\Model\Reviewer" instead. */
    class Reviewer extends \Sylius\Review\Model\Reviewer
    {
    }
}
