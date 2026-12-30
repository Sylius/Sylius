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

namespace Sylius\Payment\Encryption;

use Sylius\Payment\Encryption\Exception\EncryptionException;

/** @experimental */
trait EncryptionCheckTrait
{
    protected function isEncrypted(mixed $value): bool
    {
        return is_string($value) && str_ends_with($value, EncrypterInterface::ENCRYPTION_SUFFIX);
    }

    /** @param array<array-key, mixed> $values */
    protected function assertFullyEncrypted(array $values): void
    {
        foreach ($values as $value) {
            if (!$this->isEncrypted($value)) {
                throw EncryptionException::dataIsNotFullyEncrypted();
            }
        }
    }
}

if (!trait_exists(\Sylius\Component\Payment\Encryption\EncryptionCheckTrait::class, false)) {
    class_alias(EncryptionCheckTrait::class, \Sylius\Component\Payment\Encryption\EncryptionCheckTrait::class);
}
