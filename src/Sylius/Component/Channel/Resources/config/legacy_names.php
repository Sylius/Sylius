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
    'Sylius\Bundle\ChannelBundle\Attribute\AsChannelContext' => 'Sylius\Channel\Attribute\AsChannelContext',
    'Sylius\Bundle\ChannelBundle\Attribute\AsRequestBasedChannelResolver' => 'Sylius\Channel\Attribute\AsRequestBasedChannelResolver',
    'Sylius\Bundle\ChannelBundle\Collector\ChannelCollector' => 'Sylius\Channel\Symfony\Collector\ChannelCollector',
    'Sylius\Bundle\ChannelBundle\Context\FakeChannel\FakeChannelCodeProvider' => 'Sylius\Channel\Symfony\Context\FakeChannel\FakeChannelCodeProvider',
    'Sylius\Bundle\ChannelBundle\Context\FakeChannel\FakeChannelCodeProviderInterface' => 'Sylius\Channel\Symfony\Context\FakeChannel\FakeChannelCodeProviderInterface',
    'Sylius\Bundle\ChannelBundle\Context\FakeChannel\FakeChannelContext' => 'Sylius\Channel\Symfony\Context\FakeChannel\FakeChannelContext',
    'Sylius\Bundle\ChannelBundle\Context\FakeChannel\FakeChannelPersister' => 'Sylius\Channel\Symfony\Context\FakeChannel\FakeChannelPersister',
    'Sylius\Bundle\ChannelBundle\DependencyInjection\Compiler\CompositeChannelContextPass' => 'Sylius\Channel\Symfony\DependencyInjection\Compiler\CompositeChannelContextPass',
    'Sylius\Bundle\ChannelBundle\DependencyInjection\Compiler\CompositeRequestResolverPass' => 'Sylius\Channel\Symfony\DependencyInjection\Compiler\CompositeRequestResolverPass',
    'Sylius\Bundle\ChannelBundle\DependencyInjection\Configuration' => 'Sylius\Channel\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\ChannelBundle\DependencyInjection\SyliusChannelExtension' => 'Sylius\Channel\Symfony\DependencyInjection\SyliusChannelExtension',
    'Sylius\Bundle\ChannelBundle\Doctrine\ORM\ChannelRepository' => 'Sylius\Channel\Doctrine\ORM\ChannelRepository',
    'Sylius\Bundle\ChannelBundle\Form\Type\ChannelChoiceType' => 'Sylius\Channel\Symfony\Form\Type\ChannelChoiceType',
    'Sylius\Bundle\ChannelBundle\Form\Type\ChannelType' => 'Sylius\Channel\Symfony\Form\Type\ChannelType',
    'Sylius\Bundle\ChannelBundle\SyliusChannelBundle' => 'Sylius\Channel\Symfony\SyliusChannelBundle',
    'Sylius\Component\Channel\Checker\ChannelDeletionChecker' => 'Sylius\Channel\Checker\ChannelDeletionChecker',
    'Sylius\Component\Channel\Checker\ChannelDeletionCheckerInterface' => 'Sylius\Channel\Checker\ChannelDeletionCheckerInterface',
    'Sylius\Component\Channel\Context\CachedPerRequestChannelContext' => 'Sylius\Channel\Context\CachedPerRequestChannelContext',
    'Sylius\Component\Channel\Context\ChannelContextInterface' => 'Sylius\Channel\Context\ChannelContextInterface',
    'Sylius\Component\Channel\Context\ChannelNotFoundException' => 'Sylius\Channel\Context\ChannelNotFoundException',
    'Sylius\Component\Channel\Context\CompositeChannelContext' => 'Sylius\Channel\Context\CompositeChannelContext',
    'Sylius\Component\Channel\Context\RequestBased\ChannelContext' => 'Sylius\Channel\Context\RequestBased\ChannelContext',
    'Sylius\Component\Channel\Context\RequestBased\CompositeRequestResolver' => 'Sylius\Channel\Context\RequestBased\CompositeRequestResolver',
    'Sylius\Component\Channel\Context\RequestBased\HostnameBasedRequestResolver' => 'Sylius\Channel\Context\RequestBased\HostnameBasedRequestResolver',
    'Sylius\Component\Channel\Context\RequestBased\RequestResolverInterface' => 'Sylius\Channel\Context\RequestBased\RequestResolverInterface',
    'Sylius\Component\Channel\Context\SingleChannelContext' => 'Sylius\Channel\Context\SingleChannelContext',
    'Sylius\Component\Channel\Factory\ChannelFactory' => 'Sylius\Channel\Factory\ChannelFactory',
    'Sylius\Component\Channel\Factory\ChannelFactoryInterface' => 'Sylius\Channel\Factory\ChannelFactoryInterface',
    'Sylius\Component\Channel\Model\Channel' => 'Sylius\Channel\Model\Channel',
    'Sylius\Component\Channel\Model\ChannelAwareInterface' => 'Sylius\Channel\Model\ChannelAwareInterface',
    'Sylius\Component\Channel\Model\ChannelInterface' => 'Sylius\Channel\Model\ChannelInterface',
    'Sylius\Component\Channel\Model\ChannelsAwareInterface' => 'Sylius\Channel\Model\ChannelsAwareInterface',
    'Sylius\Component\Channel\Repository\ChannelRepositoryInterface' => 'Sylius\Channel\Repository\ChannelRepositoryInterface',
];
