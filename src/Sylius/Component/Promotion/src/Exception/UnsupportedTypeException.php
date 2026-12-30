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

namespace Sylius\Promotion\Exception;

use Sylius\Resource\Exception\UnexpectedTypeException;

final class UnsupportedTypeException extends UnexpectedTypeException
{
}

if (!class_exists(\Sylius\Component\Promotion\Exception\UnsupportedTypeException::class, false)) {
    class_alias(UnsupportedTypeException::class, \Sylius\Component\Promotion\Exception\UnsupportedTypeException::class);
}
