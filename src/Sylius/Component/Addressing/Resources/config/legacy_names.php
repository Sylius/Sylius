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
    'Sylius\Bundle\AddressingBundle\DependencyInjection\Configuration' => 'Sylius\Addressing\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\AddressingBundle\DependencyInjection\SyliusAddressingExtension' => 'Sylius\Addressing\Symfony\DependencyInjection\SyliusAddressingExtension',
    'Sylius\Bundle\AddressingBundle\Doctrine\ORM\AddressRepository' => 'Sylius\Addressing\Doctrine\ORM\AddressRepository',
    'Sylius\Bundle\AddressingBundle\Doctrine\ORM\CountryRepository' => 'Sylius\Addressing\Doctrine\ORM\CountryRepository',
    'Sylius\Bundle\AddressingBundle\Doctrine\ORM\ProvinceRepository' => 'Sylius\Addressing\Doctrine\ORM\ProvinceRepository',
    'Sylius\Bundle\AddressingBundle\Doctrine\ORM\ZoneMemberRepository' => 'Sylius\Addressing\Doctrine\ORM\ZoneMemberRepository',
    'Sylius\Bundle\AddressingBundle\EventListener\ZoneMemberIntegrityListener' => 'Sylius\Addressing\Symfony\EventListener\ZoneMemberIntegrityListener',
    'Sylius\Bundle\AddressingBundle\Form\EventListener\BuildAddressFormSubscriber' => 'Sylius\Addressing\Symfony\Form\EventListener\BuildAddressFormSubscriber',
    'Sylius\Bundle\AddressingBundle\Form\EventListener\BuildZoneFormSubscriber' => 'Sylius\Addressing\Symfony\Form\EventListener\BuildZoneFormSubscriber',
    'Sylius\Bundle\AddressingBundle\Form\Type\AddressType' => 'Sylius\Addressing\Symfony\Form\Type\AddressType',
    'Sylius\Bundle\AddressingBundle\Form\Type\CountryChoiceType' => 'Sylius\Addressing\Symfony\Form\Type\CountryChoiceType',
    'Sylius\Bundle\AddressingBundle\Form\Type\CountryCodeChoiceType' => 'Sylius\Addressing\Symfony\Form\Type\CountryCodeChoiceType',
    'Sylius\Bundle\AddressingBundle\Form\Type\CountryType' => 'Sylius\Addressing\Symfony\Form\Type\CountryType',
    'Sylius\Bundle\AddressingBundle\Form\Type\ProvinceChoiceType' => 'Sylius\Addressing\Symfony\Form\Type\ProvinceChoiceType',
    'Sylius\Bundle\AddressingBundle\Form\Type\ProvinceCodeChoiceType' => 'Sylius\Addressing\Symfony\Form\Type\ProvinceCodeChoiceType',
    'Sylius\Bundle\AddressingBundle\Form\Type\ProvinceType' => 'Sylius\Addressing\Symfony\Form\Type\ProvinceType',
    'Sylius\Bundle\AddressingBundle\Form\Type\ZoneChoiceType' => 'Sylius\Addressing\Symfony\Form\Type\ZoneChoiceType',
    'Sylius\Bundle\AddressingBundle\Form\Type\ZoneCodeChoiceType' => 'Sylius\Addressing\Symfony\Form\Type\ZoneCodeChoiceType',
    'Sylius\Bundle\AddressingBundle\Form\Type\ZoneMemberType' => 'Sylius\Addressing\Symfony\Form\Type\ZoneMemberType',
    'Sylius\Bundle\AddressingBundle\Form\Type\ZoneType' => 'Sylius\Addressing\Symfony\Form\Type\ZoneType',
    'Sylius\Bundle\AddressingBundle\Form\Type\ZoneTypeChoiceType' => 'Sylius\Addressing\Symfony\Form\Type\ZoneTypeChoiceType',
    'Sylius\Bundle\AddressingBundle\Repository\ZoneRepository' => 'Sylius\Addressing\Doctrine\ORM\ZoneRepository',
    'Sylius\Bundle\AddressingBundle\SyliusAddressingBundle' => 'Sylius\Addressing\Symfony\SyliusAddressingBundle',
    'Sylius\Bundle\AddressingBundle\Twig\CountryNameExtension' => 'Sylius\Addressing\Twig\CountryNameExtension',
    'Sylius\Bundle\AddressingBundle\Twig\ProvinceNamingExtension' => 'Sylius\Addressing\Twig\ProvinceNamingExtension',
    'Sylius\Bundle\AddressingBundle\Validator\Constraints\ProvinceAddressConstraint' => 'Sylius\Addressing\Symfony\Validator\Constraints\ProvinceAddressConstraint',
    'Sylius\Bundle\AddressingBundle\Validator\Constraints\ProvinceAddressConstraintValidator' => 'Sylius\Addressing\Symfony\Validator\Constraints\ProvinceAddressConstraintValidator',
    'Sylius\Bundle\AddressingBundle\Validator\Constraints\UniqueProvinceCollection' => 'Sylius\Addressing\Symfony\Validator\Constraints\UniqueProvinceCollection',
    'Sylius\Bundle\AddressingBundle\Validator\Constraints\UniqueProvinceCollectionValidator' => 'Sylius\Addressing\Symfony\Validator\Constraints\UniqueProvinceCollectionValidator',
    'Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneCannotContainItself' => 'Sylius\Addressing\Symfony\Validator\Constraints\ZoneCannotContainItself',
    'Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneCannotContainItselfValidator' => 'Sylius\Addressing\Symfony\Validator\Constraints\ZoneCannotContainItselfValidator',
    'Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneMemberGroup' => 'Sylius\Addressing\Symfony\Validator\Constraints\ZoneMemberGroup',
    'Sylius\Bundle\AddressingBundle\Validator\Constraints\ZoneMemberGroupValidator' => 'Sylius\Addressing\Symfony\Validator\Constraints\ZoneMemberGroupValidator',
    'Sylius\Component\Addressing\Checker\CountryProvincesDeletionChecker' => 'Sylius\Addressing\Checker\CountryProvincesDeletionChecker',
    'Sylius\Component\Addressing\Checker\CountryProvincesDeletionCheckerInterface' => 'Sylius\Addressing\Checker\CountryProvincesDeletionCheckerInterface',
    'Sylius\Component\Addressing\Checker\ZoneDeletionChecker' => 'Sylius\Addressing\Checker\ZoneDeletionChecker',
    'Sylius\Component\Addressing\Checker\ZoneDeletionCheckerInterface' => 'Sylius\Addressing\Checker\ZoneDeletionCheckerInterface',
    'Sylius\Component\Addressing\Comparator\AddressComparator' => 'Sylius\Addressing\Comparator\AddressComparator',
    'Sylius\Component\Addressing\Comparator\AddressComparatorInterface' => 'Sylius\Addressing\Comparator\AddressComparatorInterface',
    'Sylius\Component\Addressing\Converter\CountryNameConverter' => 'Sylius\Addressing\Converter\CountryNameConverter',
    'Sylius\Component\Addressing\Converter\CountryNameConverterInterface' => 'Sylius\Addressing\Converter\CountryNameConverterInterface',
    'Sylius\Component\Addressing\Factory\ZoneFactory' => 'Sylius\Addressing\Factory\ZoneFactory',
    'Sylius\Component\Addressing\Factory\ZoneFactoryInterface' => 'Sylius\Addressing\Factory\ZoneFactoryInterface',
    'Sylius\Component\Addressing\Matcher\ZoneMatcher' => 'Sylius\Addressing\Matcher\ZoneMatcher',
    'Sylius\Component\Addressing\Matcher\ZoneMatcherInterface' => 'Sylius\Addressing\Matcher\ZoneMatcherInterface',
    'Sylius\Component\Addressing\Model\Address' => 'Sylius\Addressing\Model\Address',
    'Sylius\Component\Addressing\Model\AddressInterface' => 'Sylius\Addressing\Model\AddressInterface',
    'Sylius\Component\Addressing\Model\AddressLogEntry' => 'Sylius\Addressing\Model\AddressLogEntry',
    'Sylius\Component\Addressing\Model\Country' => 'Sylius\Addressing\Model\Country',
    'Sylius\Component\Addressing\Model\CountryInterface' => 'Sylius\Addressing\Model\CountryInterface',
    'Sylius\Component\Addressing\Model\Province' => 'Sylius\Addressing\Model\Province',
    'Sylius\Component\Addressing\Model\ProvinceInterface' => 'Sylius\Addressing\Model\ProvinceInterface',
    'Sylius\Component\Addressing\Model\Scope' => 'Sylius\Addressing\Model\Scope',
    'Sylius\Component\Addressing\Model\Zone' => 'Sylius\Addressing\Model\Zone',
    'Sylius\Component\Addressing\Model\ZoneInterface' => 'Sylius\Addressing\Model\ZoneInterface',
    'Sylius\Component\Addressing\Model\ZoneMember' => 'Sylius\Addressing\Model\ZoneMember',
    'Sylius\Component\Addressing\Model\ZoneMemberInterface' => 'Sylius\Addressing\Model\ZoneMemberInterface',
    'Sylius\Component\Addressing\Provider\ProvinceNamingProvider' => 'Sylius\Addressing\Provider\ProvinceNamingProvider',
    'Sylius\Component\Addressing\Provider\ProvinceNamingProviderInterface' => 'Sylius\Addressing\Provider\ProvinceNamingProviderInterface',
    'Sylius\Component\Addressing\Repository\AddressRepositoryInterface' => 'Sylius\Addressing\Repository\AddressRepositoryInterface',
    'Sylius\Component\Addressing\Repository\CountryRepositoryInterface' => 'Sylius\Addressing\Repository\CountryRepositoryInterface',
    'Sylius\Component\Addressing\Repository\ProvinceRepositoryInterface' => 'Sylius\Addressing\Repository\ProvinceRepositoryInterface',
    'Sylius\Component\Addressing\Repository\ZoneMemberRepositoryInterface' => 'Sylius\Addressing\Repository\ZoneMemberRepositoryInterface',
    'Sylius\Component\Addressing\Repository\ZoneRepositoryInterface' => 'Sylius\Addressing\Repository\ZoneRepositoryInterface',
];
