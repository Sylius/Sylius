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
    'Sylius\Bundle\TaxationBundle\Attribute\AsTaxCalculator' => 'Sylius\Taxation\Attribute\AsTaxCalculator',
    'Sylius\Bundle\TaxationBundle\DependencyInjection\Compiler\RegisterCalculatorsPass' => 'Sylius\Taxation\Symfony\DependencyInjection\Compiler\RegisterCalculatorsPass',
    'Sylius\Bundle\TaxationBundle\DependencyInjection\Configuration' => 'Sylius\Taxation\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\TaxationBundle\DependencyInjection\SyliusTaxationExtension' => 'Sylius\Taxation\Symfony\DependencyInjection\SyliusTaxationExtension',
    'Sylius\Bundle\TaxationBundle\Doctrine\ORM\TaxCategoryRepository' => 'Sylius\Taxation\Doctrine\ORM\TaxCategoryRepository',
    'Sylius\Bundle\TaxationBundle\Form\Type\TaxCalculatorChoiceType' => 'Sylius\Taxation\Symfony\Form\Type\TaxCalculatorChoiceType',
    'Sylius\Bundle\TaxationBundle\Form\Type\TaxCategoryChoiceType' => 'Sylius\Taxation\Symfony\Form\Type\TaxCategoryChoiceType',
    'Sylius\Bundle\TaxationBundle\Form\Type\TaxCategoryType' => 'Sylius\Taxation\Symfony\Form\Type\TaxCategoryType',
    'Sylius\Bundle\TaxationBundle\Form\Type\TaxRateType' => 'Sylius\Taxation\Symfony\Form\Type\TaxRateType',
    'Sylius\Bundle\TaxationBundle\SyliusTaxationBundle' => 'Sylius\Taxation\Symfony\SyliusTaxationBundle',
    'Sylius\Component\Taxation\Calculator\CalculatorInterface' => 'Sylius\Taxation\Calculator\CalculatorInterface',
    'Sylius\Component\Taxation\Calculator\DecimalCalculator' => 'Sylius\Taxation\Calculator\DecimalCalculator',
    'Sylius\Component\Taxation\Calculator\DefaultCalculator' => 'Sylius\Taxation\Calculator\DefaultCalculator',
    'Sylius\Component\Taxation\Calculator\DelegatingCalculator' => 'Sylius\Taxation\Calculator\DelegatingCalculator',
    'Sylius\Component\Taxation\Checker\TaxRateDateEligibilityChecker' => 'Sylius\Taxation\Checker\TaxRateDateEligibilityChecker',
    'Sylius\Component\Taxation\Checker\TaxRateDateEligibilityCheckerInterface' => 'Sylius\Taxation\Checker\TaxRateDateEligibilityCheckerInterface',
    'Sylius\Component\Taxation\Model\TaxCategory' => 'Sylius\Taxation\Model\TaxCategory',
    'Sylius\Component\Taxation\Model\TaxCategoryInterface' => 'Sylius\Taxation\Model\TaxCategoryInterface',
    'Sylius\Component\Taxation\Model\TaxRate' => 'Sylius\Taxation\Model\TaxRate',
    'Sylius\Component\Taxation\Model\TaxRateInterface' => 'Sylius\Taxation\Model\TaxRateInterface',
    'Sylius\Component\Taxation\Model\TaxableInterface' => 'Sylius\Taxation\Model\TaxableInterface',
    'Sylius\Component\Taxation\Repository\TaxCategoryRepositoryInterface' => 'Sylius\Taxation\Repository\TaxCategoryRepositoryInterface',
    'Sylius\Component\Taxation\Resolver\TaxRateResolver' => 'Sylius\Taxation\Resolver\TaxRateResolver',
    'Sylius\Component\Taxation\Resolver\TaxRateResolverInterface' => 'Sylius\Taxation\Resolver\TaxRateResolverInterface',
];
