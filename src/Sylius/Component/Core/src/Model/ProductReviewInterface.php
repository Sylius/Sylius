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

use Sylius\Component\Review\Model\ReviewInterface;

interface ProductReviewInterface extends ReviewInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Model\ProductReviewInterface::class, false)) {
    class_alias(ProductReviewInterface::class, \Sylius\Component\Core\Model\ProductReviewInterface::class);
}
