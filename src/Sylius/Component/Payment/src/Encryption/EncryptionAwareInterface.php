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

/**
 * Marker interface for encryption purposes
 *
 * @experimental
 */
interface EncryptionAwareInterface
{
}

if (!interface_exists(\Sylius\Component\Payment\Encryption\EncryptionAwareInterface::class, false)) {
    class_alias(EncryptionAwareInterface::class, \Sylius\Component\Payment\Encryption\EncryptionAwareInterface::class);
}
