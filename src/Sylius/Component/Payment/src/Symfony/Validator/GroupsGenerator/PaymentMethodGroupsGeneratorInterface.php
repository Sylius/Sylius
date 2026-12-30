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

namespace Sylius\Payment\Symfony\Validator\GroupsGenerator;

use Sylius\Payment\Model\PaymentMethodInterface;

interface PaymentMethodGroupsGeneratorInterface
{
    /** @return array<string> */
    public function __invoke(PaymentMethodInterface $paymentMethod): array;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Validator\GroupsGenerator\PaymentMethodGroupsGeneratorInterface::class, false)) {
    class_alias(PaymentMethodGroupsGeneratorInterface::class, \Sylius\Bundle\PaymentBundle\Validator\GroupsGenerator\PaymentMethodGroupsGeneratorInterface::class);
}
