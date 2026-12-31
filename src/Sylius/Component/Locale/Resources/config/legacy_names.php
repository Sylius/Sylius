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
    'Sylius\Bundle\LocaleBundle\Attribute\AsLocaleContext' => 'Sylius\Locale\Attribute\AsLocaleContext',
    'Sylius\Bundle\LocaleBundle\Checker\LocaleUsageChecker' => 'Sylius\Locale\Checker\LocaleUsageChecker',
    'Sylius\Bundle\LocaleBundle\Checker\LocaleUsageCheckerInterface' => 'Sylius\Locale\Checker\LocaleUsageCheckerInterface',
    'Sylius\Bundle\LocaleBundle\Context\RequestBasedLocaleContext' => 'Sylius\Locale\Symfony\Context\RequestBasedLocaleContext',
    'Sylius\Bundle\LocaleBundle\Context\RequestHeaderBasedLocaleContext' => 'Sylius\Locale\Symfony\Context\RequestHeaderBasedLocaleContext',
    'Sylius\Bundle\LocaleBundle\DependencyInjection\Compiler\CompositeLocaleContextPass' => 'Sylius\Locale\Symfony\DependencyInjection\Compiler\CompositeLocaleContextPass',
    'Sylius\Bundle\LocaleBundle\DependencyInjection\Configuration' => 'Sylius\Locale\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\LocaleBundle\DependencyInjection\SyliusLocaleExtension' => 'Sylius\Locale\Symfony\DependencyInjection\SyliusLocaleExtension',
    'Sylius\Bundle\LocaleBundle\Doctrine\EventListener\LocaleModificationListener' => 'Sylius\Locale\Doctrine\EventListener\LocaleModificationListener',
    'Sylius\Bundle\LocaleBundle\Form\DataTransformer\LocaleToCodeTransformer' => 'Sylius\Locale\Symfony\Form\DataTransformer\LocaleToCodeTransformer',
    'Sylius\Bundle\LocaleBundle\Form\Type\LocaleChoiceType' => 'Sylius\Locale\Symfony\Form\Type\LocaleChoiceType',
    'Sylius\Bundle\LocaleBundle\Form\Type\LocaleType' => 'Sylius\Locale\Symfony\Form\Type\LocaleType',
    'Sylius\Bundle\LocaleBundle\Listener\RequestLocaleSetter' => 'Sylius\Locale\Symfony\Listener\RequestLocaleSetter',
    'Sylius\Bundle\LocaleBundle\SyliusLocaleBundle' => 'Sylius\Locale\Symfony\SyliusLocaleBundle',
    'Sylius\Bundle\LocaleBundle\Twig\LocaleExtension' => 'Sylius\Locale\Twig\LocaleExtension',
    'Sylius\Component\Locale\Context\CompositeLocaleContext' => 'Sylius\Locale\Context\CompositeLocaleContext',
    'Sylius\Component\Locale\Context\ImmutableLocaleContext' => 'Sylius\Locale\Context\ImmutableLocaleContext',
    'Sylius\Component\Locale\Context\LocaleContextInterface' => 'Sylius\Locale\Context\LocaleContextInterface',
    'Sylius\Component\Locale\Context\LocaleNotFoundException' => 'Sylius\Locale\Context\LocaleNotFoundException',
    'Sylius\Component\Locale\Context\ProviderBasedLocaleContext' => 'Sylius\Locale\Context\ProviderBasedLocaleContext',
    'Sylius\Component\Locale\Converter\LocaleConverter' => 'Sylius\Locale\Converter\LocaleConverter',
    'Sylius\Component\Locale\Converter\LocaleConverterInterface' => 'Sylius\Locale\Converter\LocaleConverterInterface',
    'Sylius\Component\Locale\Model\Locale' => 'Sylius\Locale\Model\Locale',
    'Sylius\Component\Locale\Model\LocaleInterface' => 'Sylius\Locale\Model\LocaleInterface',
    'Sylius\Component\Locale\Model\LocalesAwareInterface' => 'Sylius\Locale\Model\LocalesAwareInterface',
    'Sylius\Component\Locale\Provider\CachedLocaleCollectionProvider' => 'Sylius\Locale\Provider\CachedLocaleCollectionProvider',
    'Sylius\Component\Locale\Provider\LocaleCollectionProvider' => 'Sylius\Locale\Provider\LocaleCollectionProvider',
    'Sylius\Component\Locale\Provider\LocaleCollectionProviderInterface' => 'Sylius\Locale\Provider\LocaleCollectionProviderInterface',
    'Sylius\Component\Locale\Provider\LocaleProvider' => 'Sylius\Locale\Provider\LocaleProvider',
    'Sylius\Component\Locale\Provider\LocaleProviderInterface' => 'Sylius\Locale\Provider\LocaleProviderInterface',
];
