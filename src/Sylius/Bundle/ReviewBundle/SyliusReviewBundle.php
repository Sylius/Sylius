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

namespace Sylius\Bundle\ReviewBundle;

class_exists(\Sylius\Review\Symfony\SyliusReviewBundle::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Review\Symfony\SyliusReviewBundle" instead. */
    final class SyliusReviewBundle extends \Sylius\Review\Symfony\SyliusReviewBundle
    {
    }
}
