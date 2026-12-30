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

use Sylius\Payment\Model\GatewayConfigInterface;

interface GatewayConfigGroupsGeneratorInterface
{
    /** @return array<string> */
    public function __invoke(GatewayConfigInterface $gatewayConfig): array;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Validator\GroupsGenerator\GatewayConfigGroupsGeneratorInterface::class, false)) {
    class_alias(GatewayConfigGroupsGeneratorInterface::class, \Sylius\Bundle\PaymentBundle\Validator\GroupsGenerator\GatewayConfigGroupsGeneratorInterface::class);
}
