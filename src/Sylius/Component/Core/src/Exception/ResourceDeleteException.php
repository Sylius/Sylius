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

class ResourceDeleteException extends \RuntimeException
{
    public function __construct(
        private ?string $resourceName = null,
        string $message = '',
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        if (empty($message)) {
            $message = sprintf('Cannot delete, the %s is in use.', $resourceName);
        }

        parent::__construct($message, $code, $previous);
    }

    public function getResourceName(): ?string
    {
        return $this->resourceName;
    }
}

if (!class_exists(\Sylius\Component\Core\Exception\ResourceDeleteException::class, false)) {
    class_alias(ResourceDeleteException::class, \Sylius\Component\Core\Exception\ResourceDeleteException::class);
}
