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

namespace Sylius\Core\CommandDispatcher;

interface ResetPasswordDispatcherInterface
{
    public function dispatch(string $token, string $password): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CommandDispatcher\ResetPasswordDispatcherInterface::class, false)) {
    class_alias(ResetPasswordDispatcherInterface::class, \Sylius\Bundle\CoreBundle\CommandDispatcher\ResetPasswordDispatcherInterface::class);
}
