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

/** The new names of the classes, indexed by the former ones that are kept until Sylius 3.0 */
return [
    'Sylius\Bundle\ReviewBundle\DependencyInjection\Compiler\RegisterReviewFactoryPass' => 'Sylius\Review\Symfony\DependencyInjection\Compiler\RegisterReviewFactoryPass',
    'Sylius\Bundle\ReviewBundle\DependencyInjection\Configuration' => 'Sylius\Review\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\ReviewBundle\DependencyInjection\SyliusReviewExtension' => 'Sylius\Review\Symfony\DependencyInjection\SyliusReviewExtension',
    'Sylius\Bundle\ReviewBundle\Doctrine\ORM\Subscriber\LoadMetadataSubscriber' => 'Sylius\Review\Doctrine\ORM\Subscriber\LoadMetadataSubscriber',
    'Sylius\Bundle\ReviewBundle\EventListener\ReviewChangeListener' => 'Sylius\Review\Doctrine\ORM\EventListener\ReviewChangeListener',
    'Sylius\Bundle\ReviewBundle\Form\Type\ReviewType' => 'Sylius\Review\Symfony\Form\Type\ReviewType',
    'Sylius\Bundle\ReviewBundle\SyliusReviewBundle' => 'Sylius\Review\Symfony\SyliusReviewBundle',
    'Sylius\Bundle\ReviewBundle\Updater\AverageRatingUpdater' => 'Sylius\Review\Updater\AverageRatingUpdater',
    'Sylius\Bundle\ReviewBundle\Updater\ReviewableRatingUpdaterInterface' => 'Sylius\Review\Updater\ReviewableRatingUpdaterInterface',
    'Sylius\Component\Review\Calculator\AverageRatingCalculator' => 'Sylius\Review\Calculator\AverageRatingCalculator',
    'Sylius\Component\Review\Calculator\ReviewableRatingCalculatorInterface' => 'Sylius\Review\Calculator\ReviewableRatingCalculatorInterface',
    'Sylius\Component\Review\Factory\ReviewFactory' => 'Sylius\Review\Factory\ReviewFactory',
    'Sylius\Component\Review\Factory\ReviewFactoryInterface' => 'Sylius\Review\Factory\ReviewFactoryInterface',
    'Sylius\Component\Review\Model\Review' => 'Sylius\Review\Model\Review',
    'Sylius\Component\Review\Model\ReviewInterface' => 'Sylius\Review\Model\ReviewInterface',
    'Sylius\Component\Review\Model\ReviewableInterface' => 'Sylius\Review\Model\ReviewableInterface',
    'Sylius\Component\Review\Model\Reviewer' => 'Sylius\Review\Model\Reviewer',
    'Sylius\Component\Review\Model\ReviewerInterface' => 'Sylius\Review\Model\ReviewerInterface',
];
