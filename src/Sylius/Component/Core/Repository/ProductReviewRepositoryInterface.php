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

namespace Sylius\Component\Core\Repository;

interface_exists(\Sylius\Core\Repository\ProductReviewRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Repository\ProductReviewRepositoryInterface" instead.
     *
     * @template T of \Sylius\Component\Review\Model\ReviewInterface
     *
     * @extends \Sylius\Core\Repository\ProductReviewRepositoryInterface<T>
     */
    interface ProductReviewRepositoryInterface extends \Sylius\Core\Repository\ProductReviewRepositoryInterface
    {
    }
}
