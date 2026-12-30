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

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

interface AfterPayResponseProviderInterface
{
    public function getResponse(Request $request): Response;

    public function supports(Request $request): bool;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\OrderPay\Provider\AfterPayResponseProviderInterface::class, false)) {
    class_alias(AfterPayResponseProviderInterface::class, \Sylius\Bundle\CoreBundle\OrderPay\Provider\AfterPayResponseProviderInterface::class);
}
