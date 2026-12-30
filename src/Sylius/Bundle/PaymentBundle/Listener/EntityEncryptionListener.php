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

namespace Sylius\Bundle\PaymentBundle\Listener;

class_exists(\Sylius\Payment\Doctrine\ORM\EventListener\EntityEncryptionListener::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Payment\Doctrine\ORM\EventListener\EntityEncryptionListener" instead.
     *
     * @template T of \Sylius\Payment\Encryption\EncryptionAwareInterface
     *
     * @extends \Sylius\Payment\Doctrine\ORM\EventListener\EntityEncryptionListener<T>
     */
    class EntityEncryptionListener extends \Sylius\Payment\Doctrine\ORM\EventListener\EntityEncryptionListener
    {
    }
}
