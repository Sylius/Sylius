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

namespace Sylius\Component\User\Security;

class_exists(\Sylius\User\Security\PasswordUpdater::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\User\Security\PasswordUpdater" instead. */
    final readonly class PasswordUpdater extends \Sylius\User\Security\PasswordUpdater
    {
    }
}
