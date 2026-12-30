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

namespace Sylius\Core\Factory;

use Sylius\Core\Model\AddressInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of OrderInterface
 *
 * @implements OrderFactoryInterface<T>
 */
final class OrderFactory implements OrderFactoryInterface
{
    /** @param FactoryInterface<T> $decoratedFactory */
    public function __construct(
        private FactoryInterface $decoratedFactory,
    ) {
    }

    public function createNew(): OrderInterface
    {
        /** @var OrderInterface $order */
        $order = $this->decoratedFactory->createNew();

        return $order;
    }

    public function createNewCart(
        ChannelInterface $channel,
        ?CustomerInterface $customer,
        string $localeCode,
        ?string $tokenValue = null,
    ): OrderInterface {
        $cart = $this->createNew();
        $cart->setState(OrderInterface::STATE_CART);
        $cart->setChannel($channel);
        $cart->setLocaleCode($localeCode);
        $cart->setCurrencyCode($channel->getBaseCurrency()->getCode());

        if (null !== $tokenValue) {
            $cart->setTokenValue($tokenValue);
        }

        if (null !== $customer) {
            $cart->setCustomerWithAuthorization($customer);
            $cart->setBillingAddress($this->getDefaultAddress($customer));
        }

        return $cart;
    }

    private function getDefaultAddress(CustomerInterface $customer): ?AddressInterface
    {
        $defaultAddress = $customer->getDefaultAddress();
        if (null !== $defaultAddress) {
            $clonedAddress = clone $defaultAddress;
            $clonedAddress->setCustomer(null);

            return $clonedAddress;
        }

        return null;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Factory\OrderFactory::class, false)) {
    class_alias(OrderFactory::class, \Sylius\Bundle\CoreBundle\Factory\OrderFactory::class);
}
