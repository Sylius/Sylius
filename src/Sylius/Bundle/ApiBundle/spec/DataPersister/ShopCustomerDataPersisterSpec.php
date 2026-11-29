<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Paweł Jędrzejewski
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace spec\Sylius\Bundle\ApiBundle\DataPersister;

use ApiPlatform\Core\DataPersister\ContextAwareDataPersisterInterface;
use PhpSpec\ObjectBehavior;
use Prophecy\Argument;
use Sylius\Bundle\ApiBundle\Command\Account\ResendVerificationEmail;
use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Core\Model\CustomerInterface;
use Sylius\Component\Core\Model\ProductInterface;
use Sylius\Component\Core\Model\ShopUserInterface;
use Sylius\Component\Locale\Context\LocaleContextInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

final class ShopCustomerDataPersisterSpec extends ObjectBehavior
{
    private const CONTEXT = ['item_operation_name' => 'shop_put'];

    function let(
        ContextAwareDataPersisterInterface $decoratedDataPersister,
        ChannelContextInterface $channelContext,
        LocaleContextInterface $localeContext,
        MessageBusInterface $commandBus,
    ): void {
        $this->beConstructedWith($decoratedDataPersister, $channelContext, $localeContext, $commandBus);
    }

    function it_supports_only_customers_updated_through_the_shop_api(
        CustomerInterface $customer,
        ProductInterface $product,
    ): void {
        $this->supports($customer, self::CONTEXT)->shouldReturn(true);
        $this->supports($customer, ['item_operation_name' => 'admin_put'])->shouldReturn(false);
        $this->supports($customer, ['collection_operation_name' => 'shop_post'])->shouldReturn(false);
        $this->supports($product, self::CONTEXT)->shouldReturn(false);
    }

    function it_does_nothing_more_when_the_email_has_not_changed(
        ContextAwareDataPersisterInterface $decoratedDataPersister,
        MessageBusInterface $commandBus,
        CustomerInterface $customer,
        ShopUserInterface $user,
    ): void {
        $customer->getUser()->willReturn($user);
        $customer->getEmail()->willReturn('oliver@doe.com');
        $user->getUsername()->willReturn('oliver@doe.com');

        $user->setVerifiedAt(Argument::any())->shouldNotBeCalled();
        $user->setEnabled(Argument::any())->shouldNotBeCalled();
        $commandBus->dispatch(Argument::any())->shouldNotBeCalled();
        $decoratedDataPersister->persist($customer, self::CONTEXT)->willReturn($customer)->shouldBeCalled();

        $this->persist($customer, self::CONTEXT)->shouldReturn($customer);
    }

    function it_only_erases_verification_when_the_channel_does_not_require_it(
        ContextAwareDataPersisterInterface $decoratedDataPersister,
        ChannelContextInterface $channelContext,
        MessageBusInterface $commandBus,
        CustomerInterface $customer,
        ShopUserInterface $user,
        ChannelInterface $channel,
    ): void {
        $customer->getUser()->willReturn($user);
        $customer->getEmail()->willReturn('new@doe.com');
        $user->getUsername()->willReturn('oliver@doe.com');
        $channelContext->getChannel()->willReturn($channel);
        $channel->isAccountVerificationRequired()->willReturn(false);

        $user->setVerifiedAt(null)->shouldBeCalled();
        $user->setEnabled(Argument::any())->shouldNotBeCalled();
        $commandBus->dispatch(Argument::any())->shouldNotBeCalled();
        $decoratedDataPersister->persist($customer, self::CONTEXT)->willReturn($customer)->shouldBeCalled();

        $this->persist($customer, self::CONTEXT)->shouldReturn($customer);
    }

    function it_disables_the_user_and_resends_verification_when_the_channel_requires_it(
        ContextAwareDataPersisterInterface $decoratedDataPersister,
        ChannelContextInterface $channelContext,
        LocaleContextInterface $localeContext,
        MessageBusInterface $commandBus,
        CustomerInterface $customer,
        ShopUserInterface $user,
        ChannelInterface $channel,
    ): void {
        $customer->getUser()->willReturn($user);
        $customer->getEmail()->willReturn('new@doe.com');
        $user->getUsername()->willReturn('oliver@doe.com');
        $user->getId()->willReturn(42);
        $channelContext->getChannel()->willReturn($channel);
        $channel->isAccountVerificationRequired()->willReturn(true);
        $channel->getCode()->willReturn('WEB');
        $localeContext->getLocaleCode()->willReturn('en_US');

        $user->setVerifiedAt(null)->shouldBeCalled();
        $user->setEnabled(false)->shouldBeCalled();
        $decoratedDataPersister->persist($customer, self::CONTEXT)->willReturn($customer)->shouldBeCalled();

        $commandBus
            ->dispatch(Argument::that(
                static fn ($command): bool => $command instanceof ResendVerificationEmail &&
                42 === $command->getShopUserId() &&
                'WEB' === $command->getChannelCode() &&
                'en_US' === $command->getLocaleCode(),
            ))
            ->willReturn(new Envelope(new \stdClass()))
            ->shouldBeCalled()
        ;

        $this->persist($customer, self::CONTEXT)->shouldReturn($customer);
    }
}
