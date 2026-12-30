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

namespace Sylius\Core\Model;

use Sylius\Component\Review\Model\ReviewerInterface;

interface ProductReviewerInterface extends ReviewerInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Model\ProductReviewerInterface::class, false)) {
    class_alias(ProductReviewerInterface::class, \Sylius\Component\Core\Model\ProductReviewerInterface::class);
}
