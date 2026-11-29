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

namespace Sylius\Bundle\ApiBundle\DataPersister;

use ApiPlatform\Core\DataPersister\ContextAwareDataPersisterInterface;
use Sylius\Bundle\ApiBundle\Command\Account\ResendVerificationEmail;
use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Core\Model\CustomerInterface;
use Sylius\Component\Core\Model\ShopUserInterface;
use Sylius\Component\Locale\Context\LocaleContextInterface;
use Symfony\Component\Messenger\MessageBusInterface;

/**
 * Erases the verification of a shop user changing their e-mail address through the Shop API and,
 * when the channel requires account verification, disables the user and sends a new verification e-mail.
 *
 * @experimental
 */
final class ShopCustomerDataPersister implements ContextAwareDataPersisterInterface
{
    public function __construct(
        private ContextAwareDataPersisterInterface $decoratedDataPersister,
        private ChannelContextInterface $channelContext,
        private LocaleContextInterface $localeContext,
        private MessageBusInterface $commandBus,
    ) {
    }

    public function supports($data, array $context = []): bool
    {
        return $data instanceof CustomerInterface && 'shop_put' === ($context['item_operation_name'] ?? null);
    }

    public function persist($data, array $context = [])
    {
        $user = $data->getUser();
        if (!$user instanceof ShopUserInterface || $data->getEmail() === $user->getUsername()) {
            return $this->decoratedDataPersister->persist($data, $context);
        }

        $user->setVerifiedAt(null);

        /** @var ChannelInterface $channel */
        $channel = $this->channelContext->getChannel();
        if (!$channel->isAccountVerificationRequired()) {
            return $this->decoratedDataPersister->persist($data, $context);
        }

        $user->setEnabled(false);

        $result = $this->decoratedDataPersister->persist($data, $context);

        $command = new ResendVerificationEmail();
        $command->setShopUserId($user->getId());
        $command->setChannelCode($channel->getCode());
        $command->setLocaleCode($this->localeContext->getLocaleCode());

        $this->commandBus->dispatch($command);

        return $result;
    }

    public function remove($data, array $context = [])
    {
        return $this->decoratedDataPersister->remove($data, $context);
    }
}
