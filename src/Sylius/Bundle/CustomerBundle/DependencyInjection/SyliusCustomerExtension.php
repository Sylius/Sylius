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

namespace Sylius\Bundle\CustomerBundle\DependencyInjection;

class_exists(\Sylius\Customer\Symfony\DependencyInjection\SyliusCustomerExtension::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Customer\Symfony\DependencyInjection\SyliusCustomerExtension" instead. */
    final class SyliusCustomerExtension extends \Sylius\Customer\Symfony\DependencyInjection\SyliusCustomerExtension
    {
    }
}
