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

namespace Sylius\Bundle\CustomerBundle;

class_exists(\Sylius\Customer\Symfony\SyliusCustomerBundle::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Customer\Symfony\SyliusCustomerBundle" instead. */
    final class SyliusCustomerBundle extends \Sylius\Customer\Symfony\SyliusCustomerBundle
    {
    }
}
