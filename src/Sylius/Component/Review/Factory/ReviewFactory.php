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

namespace Sylius\Component\Review\Factory;

class_exists(\Sylius\Review\Factory\ReviewFactory::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Review\Factory\ReviewFactory" instead.
     *
     * @template T of \Sylius\Review\Model\ReviewInterface
     *
     * @extends \Sylius\Review\Factory\ReviewFactory<T>
     */
    final class ReviewFactory extends \Sylius\Review\Factory\ReviewFactory
    {
    }
}
