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
    'Sylius\Bundle\CustomerBundle\DependencyInjection\Configuration' => 'Sylius\Customer\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\CustomerBundle\DependencyInjection\SyliusCustomerExtension' => 'Sylius\Customer\Symfony\DependencyInjection\SyliusCustomerExtension',
    'Sylius\Bundle\CustomerBundle\Doctrine\ORM\CustomerGroupRepository' => 'Sylius\Customer\Doctrine\ORM\CustomerGroupRepository',
    'Sylius\Bundle\CustomerBundle\Form\Type\CustomerChoiceType' => 'Sylius\Customer\Symfony\Form\Type\CustomerChoiceType',
    'Sylius\Bundle\CustomerBundle\Form\Type\CustomerGroupChoiceType' => 'Sylius\Customer\Symfony\Form\Type\CustomerGroupChoiceType',
    'Sylius\Bundle\CustomerBundle\Form\Type\CustomerGroupCodeChoiceType' => 'Sylius\Customer\Symfony\Form\Type\CustomerGroupCodeChoiceType',
    'Sylius\Bundle\CustomerBundle\Form\Type\CustomerGroupType' => 'Sylius\Customer\Symfony\Form\Type\CustomerGroupType',
    'Sylius\Bundle\CustomerBundle\Form\Type\CustomerProfileType' => 'Sylius\Customer\Symfony\Form\Type\CustomerProfileType',
    'Sylius\Bundle\CustomerBundle\Form\Type\CustomerType' => 'Sylius\Customer\Symfony\Form\Type\CustomerType',
    'Sylius\Bundle\CustomerBundle\Form\Type\GenderType' => 'Sylius\Customer\Symfony\Form\Type\GenderType',
    'Sylius\Bundle\CustomerBundle\SyliusCustomerBundle' => 'Sylius\Customer\Symfony\SyliusCustomerBundle',
    'Sylius\Component\Customer\Context\CustomerContextInterface' => 'Sylius\Customer\Context\CustomerContextInterface',
    'Sylius\Component\Customer\Model\Customer' => 'Sylius\Customer\Model\Customer',
    'Sylius\Component\Customer\Model\CustomerAwareInterface' => 'Sylius\Customer\Model\CustomerAwareInterface',
    'Sylius\Component\Customer\Model\CustomerGroup' => 'Sylius\Customer\Model\CustomerGroup',
    'Sylius\Component\Customer\Model\CustomerGroupInterface' => 'Sylius\Customer\Model\CustomerGroupInterface',
    'Sylius\Component\Customer\Model\CustomerInterface' => 'Sylius\Customer\Model\CustomerInterface',
    'Sylius\Component\Customer\Repository\CustomerGroupRepositoryInterface' => 'Sylius\Customer\Repository\CustomerGroupRepositoryInterface',
];
