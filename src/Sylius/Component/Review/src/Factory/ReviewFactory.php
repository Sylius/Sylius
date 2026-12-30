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
 * @implements ReviewFactoryInterface<T>
 */
final class ReviewFactory implements ReviewFactoryInterface
{
    /** @param FactoryInterface<T> $factory */
    public function __construct(private FactoryInterface $factory)
    {
    }

    public function createNew(): ReviewInterface
    {
        return $this->factory->createNew();
    }

    public function createForSubject(ReviewableInterface $subject): ReviewInterface
    {
        /** @var ReviewInterface $review */
        $review = $this->factory->createNew();
        $review->setReviewSubject($subject);

        return $review;
    }

    public function createForSubjectWithReviewer(ReviewableInterface $subject, ?ReviewerInterface $reviewer): ReviewInterface
    {
        /** @var ReviewInterface $review */
        $review = $this->createForSubject($subject);
        $review->setAuthor($reviewer);

        return $review;
    }
}

if (!class_exists(\Sylius\Component\Review\Factory\ReviewFactory::class, false)) {
    class_alias(ReviewFactory::class, \Sylius\Component\Review\Factory\ReviewFactory::class);
}
