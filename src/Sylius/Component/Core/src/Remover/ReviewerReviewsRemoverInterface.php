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

namespace Sylius\Core\Remover;

use Sylius\Component\Review\Model\ReviewerInterface;

interface ReviewerReviewsRemoverInterface
{
    public function removeReviewerReviews(ReviewerInterface $author): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Remover\ReviewerReviewsRemoverInterface::class, false)) {
    class_alias(ReviewerReviewsRemoverInterface::class, \Sylius\Bundle\CoreBundle\Remover\ReviewerReviewsRemoverInterface::class);
}
