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

use Sylius\Core\Model\CustomerInterface;

interface CustomerProviderInterface
{
    public function provide(string $email): CustomerInterface;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Provider\CustomerProviderInterface::class, false)) {
    class_alias(CustomerProviderInterface::class, \Sylius\Bundle\CoreBundle\Provider\CustomerProviderInterface::class);
}
