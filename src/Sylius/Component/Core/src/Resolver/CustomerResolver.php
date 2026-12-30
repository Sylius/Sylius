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

namespace Sylius\Core\Resolver;

use Sylius\Core\Exception\CustomerNotFoundException;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Provider\CustomerProviderInterface;
use Sylius\Resource\Factory\FactoryInterface;

final class CustomerResolver implements CustomerResolverInterface
{
    /** @param FactoryInterface<CustomerInterface> $customerFactory */
    public function __construct(
        private FactoryInterface $customerFactory,
        private CustomerProviderInterface $customerProvider,
    ) {
    }

    public function resolve(string $email): CustomerInterface
    {
        try {
            return $this->customerProvider->provide($email);
        } catch (CustomerNotFoundException) {
            /** @var CustomerInterface $customer */
            $customer = $this->customerFactory->createNew();
            $customer->setEmail($email);

            return $customer;
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Resolver\CustomerResolver::class, false)) {
    class_alias(CustomerResolver::class, \Sylius\Bundle\CoreBundle\Resolver\CustomerResolver::class);
}
