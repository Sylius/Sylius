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

namespace Sylius\Core\Checker;

interface CLIContextCheckerInterface
{
    public function isExecutedFromCLI(): bool;
}

if (!interface_exists(\Sylius\Component\Core\Checker\CLIContextCheckerInterface::class, false)) {
    class_alias(CLIContextCheckerInterface::class, \Sylius\Component\Core\Checker\CLIContextCheckerInterface::class);
}
