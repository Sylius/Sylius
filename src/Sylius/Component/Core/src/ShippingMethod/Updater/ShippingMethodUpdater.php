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

namespace Sylius\Core\ShippingMethod\Updater;

use Doctrine\ORM\EntityManagerInterface;
use Sylius\Core\Repository\ShippingMethodRepositoryInterface;

readonly class ShippingMethodUpdater implements ChannelAwareShippingMethodUpdaterInterface
{
    public function __construct(
        private ShippingMethodRepositoryInterface $shippingMethodRepository,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function removeChannelConfigurationFromShippingMethods(string $channelCode): void
    {
        $shippingMethods = $this->shippingMethodRepository->findByChannelCodeInConfiguration($channelCode);

        foreach ($shippingMethods as $shippingMethod) {
            $configuration = $shippingMethod->getConfiguration();
            unset($configuration[$channelCode]);
            $shippingMethod->setConfiguration($configuration);
        }

        $this->entityManager->flush();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\ShippingMethod\Updater\ShippingMethodUpdater::class, false)) {
    class_alias(ShippingMethodUpdater::class, \Sylius\Bundle\CoreBundle\ShippingMethod\Updater\ShippingMethodUpdater::class);
}
