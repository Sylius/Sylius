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

namespace Sylius\Core\Doctrine\EventListener;

use Sylius\Core\Model\AddressInterface;
use Sylius\Core\Model\Customer;
use Sylius\Resource\Symfony\EventDispatcher\GenericEvent;
use Webmozart\Assert\Assert;

final class CustomerDefaultAddressListener
{
    public function preCreate(GenericEvent $event): void
    {
        $address = $event->getSubject();

        /** @var AddressInterface $address */
        Assert::isInstanceOf($address, AddressInterface::class);

        $this->setAddressAsDefault($address);
    }

    private function setAddressAsDefault(AddressInterface $address): void
    {
        if (null !== $address->getId()) {
            return;
        }

        /** @var Customer|null $customer */
        $customer = $address->getCustomer();

        if (null !== $customer && null === $customer->getDefaultAddress()) {
            $customer->setDefaultAddress($address);
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\CustomerDefaultAddressListener::class, false)) {
    class_alias(CustomerDefaultAddressListener::class, \Sylius\Bundle\CoreBundle\EventListener\CustomerDefaultAddressListener::class);
}
