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

namespace Sylius\Core\Symfony\OrderPay\Provider;

use Sylius\Core\Model\OrderInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

interface PayResponseProviderInterface
{
    public function getResponse(Request $request, OrderInterface $order): Response;

    public function supports(Request $request, OrderInterface $order): bool;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\OrderPay\Provider\PayResponseProviderInterface::class, false)) {
    class_alias(PayResponseProviderInterface::class, \Sylius\Bundle\CoreBundle\OrderPay\Provider\PayResponseProviderInterface::class);
}
