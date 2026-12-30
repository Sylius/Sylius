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

namespace Sylius\Payment\Doctrine\EventListener;

use Sylius\Payment\Checker\GatewayConfigEncryptionCheckerInterface;
use Sylius\Payment\Doctrine\ORM\EventListener\EntityEncryptionListener;
use Sylius\Payment\Encryption\EntityEncrypterInterface;
use Sylius\Payment\Model\GatewayConfigInterface;

/**
 * @extends EntityEncryptionListener<GatewayConfigInterface>
 *
 * @experimental
 */
final class GatewayConfigEncryptionListener extends EntityEncryptionListener
{
    /**
     * @param EntityEncrypterInterface<GatewayConfigInterface> $entityEncrypter
     * @param class-string $entityClass
     */
    public function __construct(
        EntityEncrypterInterface $entityEncrypter,
        string $entityClass,
        private readonly GatewayConfigEncryptionCheckerInterface $gatewayConfigEncryptionChecker,
    ) {
        parent::__construct($entityEncrypter, $entityClass);
    }

    protected function supports(mixed $entity): bool
    {
        return
            parent::supports($entity) &&
            $this->gatewayConfigEncryptionChecker->isEncryptionEnabled($entity)
        ;
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Listener\GatewayConfigEncryptionListener::class, false)) {
    class_alias(GatewayConfigEncryptionListener::class, \Sylius\Bundle\PaymentBundle\Listener\GatewayConfigEncryptionListener::class);
}
