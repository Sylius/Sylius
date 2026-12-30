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

namespace Sylius\Core\Provider;

use Sylius\Component\User\Canonicalizer\CanonicalizerInterface;
use Sylius\Core\Exception\CustomerNotFoundException;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Repository\CustomerRepositoryInterface;

final class CustomerProvider implements CustomerProviderInterface
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository,
        private CanonicalizerInterface $canonicalizer,
    ) {
    }

    public function provide(string $email): CustomerInterface
    {
        $emailCanonical = $this->canonicalizer->canonicalize($email);

        /** @var CustomerInterface|null $customer */
        $customer = $this->customerRepository->findOneBy(['emailCanonical' => $emailCanonical]);

        if ($customer === null) {
            throw CustomerNotFoundException::withEmail($email);
        }

        return $customer;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Provider\CustomerProvider::class, false)) {
    class_alias(CustomerProvider::class, \Sylius\Bundle\CoreBundle\Provider\CustomerProvider::class);
}
