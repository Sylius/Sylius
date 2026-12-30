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

namespace Sylius\Component\Payment\Encryption;

interface_exists(\Sylius\Payment\Encryption\EntityEncrypterInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Payment\Encryption\EntityEncrypterInterface" instead.
     *
     * @template T of \Sylius\Payment\Encryption\EncryptionAwareInterface
     *
     * @extends \Sylius\Payment\Encryption\EntityEncrypterInterface<T>
     */
    interface EntityEncrypterInterface extends \Sylius\Payment\Encryption\EntityEncrypterInterface
    {
    }
}
