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

namespace Sylius\Core\Exception;

final class HandleException extends \RuntimeException
{
    public function __construct(string $handlerName, string $message, ?\Exception $previousException = null)
    {
        parent::__construct(
            sprintf(
                '%s was unable to handle this request. %s',
                $handlerName,
                $message,
            ),
            0,
            $previousException,
        );
    }
}

if (!class_exists(\Sylius\Component\Core\Exception\HandleException::class, false)) {
    class_alias(HandleException::class, \Sylius\Component\Core\Exception\HandleException::class);
}
