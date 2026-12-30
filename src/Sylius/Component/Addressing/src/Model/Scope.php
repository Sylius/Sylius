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

namespace Sylius\Addressing\Model;

interface Scope
{
    public const ALL = 'all';
}

if (!interface_exists(\Sylius\Component\Addressing\Model\Scope::class, false)) {
    class_alias(Scope::class, \Sylius\Component\Addressing\Model\Scope::class);
}
