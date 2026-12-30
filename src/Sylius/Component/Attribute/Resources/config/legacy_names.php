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
    'Sylius\Bundle\AttributeBundle\Attribute\AsAttributeType' => 'Sylius\Attribute\Attribute\AsAttributeType',
    'Sylius\Bundle\AttributeBundle\DependencyInjection\Compiler\RegisterAttributeFactoryPass' => 'Sylius\Attribute\Symfony\DependencyInjection\Compiler\RegisterAttributeFactoryPass',
    'Sylius\Bundle\AttributeBundle\DependencyInjection\Compiler\RegisterAttributeTypePass' => 'Sylius\Attribute\Symfony\DependencyInjection\Compiler\RegisterAttributeTypePass',
    'Sylius\Bundle\AttributeBundle\DependencyInjection\Configuration' => 'Sylius\Attribute\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\AttributeBundle\DependencyInjection\SyliusAttributeExtension' => 'Sylius\Attribute\Symfony\DependencyInjection\SyliusAttributeExtension',
    'Sylius\Bundle\AttributeBundle\Doctrine\ORM\AttributeRepository' => 'Sylius\Attribute\Doctrine\ORM\AttributeRepository',
    'Sylius\Bundle\AttributeBundle\Doctrine\ORM\AttributeTranslationRepository' => 'Sylius\Attribute\Doctrine\ORM\AttributeTranslationRepository',
    'Sylius\Bundle\AttributeBundle\Doctrine\ORM\AttributeValueRepository' => 'Sylius\Attribute\Doctrine\ORM\AttributeValueRepository',
    'Sylius\Bundle\AttributeBundle\Doctrine\ORM\Subscriber\LoadMetadataSubscriber' => 'Sylius\Attribute\Doctrine\ORM\Subscriber\LoadMetadataSubscriber',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeChoiceType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeChoiceType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeTranslationType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeTranslationType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeTypeChoiceType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeTypeChoiceType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\CheckboxAttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\CheckboxAttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\Configuration\DateAttributeConfigurationType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\Configuration\DateAttributeConfigurationType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\Configuration\DatetimeAttributeConfigurationType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\Configuration\DatetimeAttributeConfigurationType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\Configuration\SelectAttributeChoicesCollectionType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\Configuration\SelectAttributeChoicesCollectionType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\Configuration\SelectAttributeConfigurationType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\Configuration\SelectAttributeConfigurationType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\Configuration\SelectAttributeValueTranslationsType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\Configuration\SelectAttributeValueTranslationsType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\Configuration\TextAttributeConfigurationType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\Configuration\TextAttributeConfigurationType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\DateAttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\DateAttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\DatetimeAttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\DatetimeAttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\FloatAttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\FloatAttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\IntegerAttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\IntegerAttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\PercentAttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\PercentAttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\SelectAttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\SelectAttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\TextAttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\TextAttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeType\TextareaAttributeType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeType\TextareaAttributeType',
    'Sylius\Bundle\AttributeBundle\Form\Type\AttributeValueType' => 'Sylius\Attribute\Symfony\Form\Type\AttributeValueType',
    'Sylius\Bundle\AttributeBundle\SyliusAttributeBundle' => 'Sylius\Attribute\Symfony\SyliusAttributeBundle',
    'Sylius\Bundle\AttributeBundle\Validator\Constraints\AttributeType' => 'Sylius\Attribute\Symfony\Validator\Constraints\AttributeType',
    'Sylius\Bundle\AttributeBundle\Validator\Constraints\AttributeTypeValidator' => 'Sylius\Attribute\Symfony\Validator\Constraints\AttributeTypeValidator',
    'Sylius\Bundle\AttributeBundle\Validator\Constraints\ValidAttributeValue' => 'Sylius\Attribute\Symfony\Validator\Constraints\ValidAttributeValue',
    'Sylius\Bundle\AttributeBundle\Validator\Constraints\ValidAttributeValueValidator' => 'Sylius\Attribute\Symfony\Validator\Constraints\ValidAttributeValueValidator',
    'Sylius\Bundle\AttributeBundle\Validator\Constraints\ValidSelectAttributeConfiguration' => 'Sylius\Attribute\Symfony\Validator\Constraints\ValidSelectAttributeConfiguration',
    'Sylius\Bundle\AttributeBundle\Validator\Constraints\ValidSelectAttributeConfigurationValidator' => 'Sylius\Attribute\Symfony\Validator\Constraints\ValidSelectAttributeConfigurationValidator',
    'Sylius\Bundle\AttributeBundle\Validator\Constraints\ValidTextAttributeConfiguration' => 'Sylius\Attribute\Symfony\Validator\Constraints\ValidTextAttributeConfiguration',
    'Sylius\Bundle\AttributeBundle\Validator\Constraints\ValidTextAttributeConfigurationValidator' => 'Sylius\Attribute\Symfony\Validator\Constraints\ValidTextAttributeConfigurationValidator',
    'Sylius\Component\Attribute\AttributeType\AttributeTypeInterface' => 'Sylius\Attribute\AttributeType\AttributeTypeInterface',
    'Sylius\Component\Attribute\AttributeType\CheckboxAttributeType' => 'Sylius\Attribute\AttributeType\CheckboxAttributeType',
    'Sylius\Component\Attribute\AttributeType\DateAttributeType' => 'Sylius\Attribute\AttributeType\DateAttributeType',
    'Sylius\Component\Attribute\AttributeType\DatetimeAttributeType' => 'Sylius\Attribute\AttributeType\DatetimeAttributeType',
    'Sylius\Component\Attribute\AttributeType\FloatAttributeType' => 'Sylius\Attribute\AttributeType\FloatAttributeType',
    'Sylius\Component\Attribute\AttributeType\IntegerAttributeType' => 'Sylius\Attribute\AttributeType\IntegerAttributeType',
    'Sylius\Component\Attribute\AttributeType\PercentAttributeType' => 'Sylius\Attribute\AttributeType\PercentAttributeType',
    'Sylius\Component\Attribute\AttributeType\SelectAttributeType' => 'Sylius\Attribute\AttributeType\SelectAttributeType',
    'Sylius\Component\Attribute\AttributeType\TextAttributeType' => 'Sylius\Attribute\AttributeType\TextAttributeType',
    'Sylius\Component\Attribute\AttributeType\TextareaAttributeType' => 'Sylius\Attribute\AttributeType\TextareaAttributeType',
    'Sylius\Component\Attribute\Factory\AttributeFactory' => 'Sylius\Attribute\Factory\AttributeFactory',
    'Sylius\Component\Attribute\Factory\AttributeFactoryInterface' => 'Sylius\Attribute\Factory\AttributeFactoryInterface',
    'Sylius\Component\Attribute\Model\Attribute' => 'Sylius\Attribute\Model\Attribute',
    'Sylius\Component\Attribute\Model\AttributeInterface' => 'Sylius\Attribute\Model\AttributeInterface',
    'Sylius\Component\Attribute\Model\AttributeSubjectInterface' => 'Sylius\Attribute\Model\AttributeSubjectInterface',
    'Sylius\Component\Attribute\Model\AttributeTranslation' => 'Sylius\Attribute\Model\AttributeTranslation',
    'Sylius\Component\Attribute\Model\AttributeTranslationInterface' => 'Sylius\Attribute\Model\AttributeTranslationInterface',
    'Sylius\Component\Attribute\Model\AttributeValue' => 'Sylius\Attribute\Model\AttributeValue',
    'Sylius\Component\Attribute\Model\AttributeValueInterface' => 'Sylius\Attribute\Model\AttributeValueInterface',
    'Sylius\Component\Attribute\Repository\AttributeRepositoryInterface' => 'Sylius\Attribute\Repository\AttributeRepositoryInterface',
    'Sylius\Component\Attribute\Repository\AttributeTranslationRepositoryInterface' => 'Sylius\Attribute\Repository\AttributeTranslationRepositoryInterface',
    'Sylius\Component\Attribute\Repository\AttributeValueRepositoryInterface' => 'Sylius\Attribute\Repository\AttributeValueRepositoryInterface',
];
