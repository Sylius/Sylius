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

namespace Sylius\User\Security\Checker;

interface UniquenessCheckerInterface
{
    public function isUnique(string $token): bool;
}

if (!interface_exists(\Sylius\Component\User\Security\Checker\UniquenessCheckerInterface::class, false)) {
    class_alias(UniquenessCheckerInterface::class, \Sylius\Component\User\Security\Checker\UniquenessCheckerInterface::class);
}
