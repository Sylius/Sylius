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

use Sylius\Component\Addressing\Model\Scope as BaseScope;

interface Scope extends BaseScope
{
    public const SHIPPING = 'shipping';

    public const TAX = 'tax';
}

if (!interface_exists(\Sylius\Component\Core\Model\Scope::class, false)) {
    class_alias(Scope::class, \Sylius\Component\Core\Model\Scope::class);
}
