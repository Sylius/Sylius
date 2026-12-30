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

namespace Sylius\Bundle\CoreBundle\OrderPay\Provider;

interface_exists(\Sylius\Core\Symfony\OrderPay\Provider\AfterPayResponseProviderInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Symfony\OrderPay\Provider\AfterPayResponseProviderInterface" instead. */
    interface AfterPayResponseProviderInterface extends \Sylius\Core\Symfony\OrderPay\Provider\AfterPayResponseProviderInterface
    {
    }
}
