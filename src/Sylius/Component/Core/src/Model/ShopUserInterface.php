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

namespace Sylius\Core\Model;

use Sylius\Component\Customer\Model\CustomerAwareInterface;
use Sylius\Component\User\Model\UserInterface as BaseUserInterface;

interface ShopUserInterface extends BaseUserInterface, CustomerAwareInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Model\ShopUserInterface::class, false)) {
    class_alias(ShopUserInterface::class, \Sylius\Component\Core\Model\ShopUserInterface::class);
}
