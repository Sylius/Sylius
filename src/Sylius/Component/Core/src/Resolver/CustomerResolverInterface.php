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

use Sylius\Core\Model\CustomerInterface;

interface CustomerResolverInterface
{
    public function resolve(string $email): CustomerInterface;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Resolver\CustomerResolverInterface::class, false)) {
    class_alias(CustomerResolverInterface::class, \Sylius\Bundle\CoreBundle\Resolver\CustomerResolverInterface::class);
}
