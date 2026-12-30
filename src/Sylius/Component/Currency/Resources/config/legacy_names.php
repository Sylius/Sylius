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
    'Sylius\Bundle\CurrencyBundle\Attribute\AsCurrencyContext' => 'Sylius\Currency\Attribute\AsCurrencyContext',
    'Sylius\Bundle\CurrencyBundle\DependencyInjection\Compiler\CompositeCurrencyContextPass' => 'Sylius\Currency\Symfony\DependencyInjection\Compiler\CompositeCurrencyContextPass',
    'Sylius\Bundle\CurrencyBundle\DependencyInjection\Configuration' => 'Sylius\Currency\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\CurrencyBundle\DependencyInjection\SyliusCurrencyExtension' => 'Sylius\Currency\Symfony\DependencyInjection\SyliusCurrencyExtension',
    'Sylius\Bundle\CurrencyBundle\Doctrine\ORM\CurrencyRepository' => 'Sylius\Currency\Doctrine\ORM\CurrencyRepository',
    'Sylius\Bundle\CurrencyBundle\Doctrine\ORM\ExchangeRateRepository' => 'Sylius\Currency\Doctrine\ORM\ExchangeRateRepository',
    'Sylius\Bundle\CurrencyBundle\Form\Type\CurrencyChoiceType' => 'Sylius\Currency\Symfony\Form\Type\CurrencyChoiceType',
    'Sylius\Bundle\CurrencyBundle\Form\Type\CurrencyType' => 'Sylius\Currency\Symfony\Form\Type\CurrencyType',
    'Sylius\Bundle\CurrencyBundle\Form\Type\ExchangeRateType' => 'Sylius\Currency\Symfony\Form\Type\ExchangeRateType',
    'Sylius\Bundle\CurrencyBundle\SyliusCurrencyBundle' => 'Sylius\Currency\Symfony\SyliusCurrencyBundle',
    'Sylius\Bundle\CurrencyBundle\Twig\CurrencyExtension' => 'Sylius\Currency\Twig\CurrencyExtension',
    'Sylius\Bundle\CurrencyBundle\Validator\Constraints\DifferentSourceTargetCurrency' => 'Sylius\Currency\Symfony\Validator\Constraints\DifferentSourceTargetCurrency',
    'Sylius\Bundle\CurrencyBundle\Validator\Constraints\DifferentSourceTargetCurrencyValidator' => 'Sylius\Currency\Symfony\Validator\Constraints\DifferentSourceTargetCurrencyValidator',
    'Sylius\Bundle\CurrencyBundle\Validator\Constraints\UniqueCurrencyPair' => 'Sylius\Currency\Symfony\Validator\Constraints\UniqueCurrencyPair',
    'Sylius\Bundle\CurrencyBundle\Validator\Constraints\UniqueCurrencyPairValidator' => 'Sylius\Currency\Symfony\Validator\Constraints\UniqueCurrencyPairValidator',
    'Sylius\Component\Currency\Context\CompositeCurrencyContext' => 'Sylius\Currency\Context\CompositeCurrencyContext',
    'Sylius\Component\Currency\Context\CurrencyContextInterface' => 'Sylius\Currency\Context\CurrencyContextInterface',
    'Sylius\Component\Currency\Context\CurrencyNotFoundException' => 'Sylius\Currency\Context\CurrencyNotFoundException',
    'Sylius\Component\Currency\Converter\CurrencyConverter' => 'Sylius\Currency\Converter\CurrencyConverter',
    'Sylius\Component\Currency\Converter\CurrencyConverterInterface' => 'Sylius\Currency\Converter\CurrencyConverterInterface',
    'Sylius\Component\Currency\Converter\CurrencyNameConverter' => 'Sylius\Currency\Converter\CurrencyNameConverter',
    'Sylius\Component\Currency\Converter\CurrencyNameConverterInterface' => 'Sylius\Currency\Converter\CurrencyNameConverterInterface',
    'Sylius\Component\Currency\Model\CurrenciesAwareInterface' => 'Sylius\Currency\Model\CurrenciesAwareInterface',
    'Sylius\Component\Currency\Model\Currency' => 'Sylius\Currency\Model\Currency',
    'Sylius\Component\Currency\Model\CurrencyInterface' => 'Sylius\Currency\Model\CurrencyInterface',
    'Sylius\Component\Currency\Model\ExchangeRate' => 'Sylius\Currency\Model\ExchangeRate',
    'Sylius\Component\Currency\Model\ExchangeRateInterface' => 'Sylius\Currency\Model\ExchangeRateInterface',
    'Sylius\Component\Currency\Repository\CurrencyRepositoryInterface' => 'Sylius\Currency\Repository\CurrencyRepositoryInterface',
    'Sylius\Component\Currency\Repository\ExchangeRateRepositoryInterface' => 'Sylius\Currency\Repository\ExchangeRateRepositoryInterface',
];
