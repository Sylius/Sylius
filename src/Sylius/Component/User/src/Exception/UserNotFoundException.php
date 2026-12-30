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

namespace Sylius\User\Exception;

use Webmozart\Assert\InvalidArgumentException;

class UserNotFoundException extends InvalidArgumentException
{
}

if (!class_exists(\Sylius\Bundle\UserBundle\Exception\UserNotFoundException::class, false)) {
    class_alias(UserNotFoundException::class, \Sylius\Bundle\UserBundle\Exception\UserNotFoundException::class);
}
