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

namespace Sylius\Review\Doctrine\ORM\EventListener;

use Doctrine\ORM\Event\PreRemoveEventArgs;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Sylius\Review\Model\ReviewInterface;
use Sylius\Review\Updater\ReviewableRatingUpdaterInterface;

final readonly class ReviewChangeListener
{
    public function __construct(private ReviewableRatingUpdaterInterface $averageRatingUpdater)
    {
    }

    public function postPersist(LifecycleEventArgs $args): void
    {
        $this->recalculateSubjectRating($args);
    }

    public function postUpdate(LifecycleEventArgs $args): void
    {
        $this->recalculateSubjectRating($args);
    }

    public function preRemove(LifecycleEventArgs $args): void
    {
        $this->recalculateSubjectRating($args);
    }

    public function recalculateSubjectRating(LifecycleEventArgs $args): void
    {
        $subject = $args->getObject();

        if (!$subject instanceof ReviewInterface) {
            return;
        }

        $reviewSubject = $subject->getReviewSubject();

        if ($args instanceof PreRemoveEventArgs) {
            $reviewSubject->removeReview($subject);
        }

        $this->averageRatingUpdater->update($reviewSubject);
    }
}

if (!class_exists(\Sylius\Bundle\ReviewBundle\EventListener\ReviewChangeListener::class, false)) {
    class_alias(ReviewChangeListener::class, \Sylius\Bundle\ReviewBundle\EventListener\ReviewChangeListener::class);
}
