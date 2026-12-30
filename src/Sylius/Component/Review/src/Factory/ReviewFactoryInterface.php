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

namespace Sylius\Review\Factory;

use Sylius\Resource\Factory\FactoryInterface;
use Sylius\Review\Model\ReviewableInterface;
use Sylius\Review\Model\ReviewerInterface;
use Sylius\Review\Model\ReviewInterface;

/**
 * @template T of ReviewInterface
 *
 * @extends FactoryInterface<T>
 */
interface ReviewFactoryInterface extends FactoryInterface
{
    public function createForSubject(ReviewableInterface $subject): ReviewInterface;

    public function createForSubjectWithReviewer(ReviewableInterface $subject, ?ReviewerInterface $reviewer): ReviewInterface;
}

if (!interface_exists(\Sylius\Component\Review\Factory\ReviewFactoryInterface::class, false)) {
    class_alias(ReviewFactoryInterface::class, \Sylius\Component\Review\Factory\ReviewFactoryInterface::class);
}
