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

namespace Sylius\Core\PriceHistory\EventListener;

use Doctrine\Persistence\Event\LifecycleEventArgs;
use Sylius\Core\Model\ChannelPricingInterface;
use Sylius\Core\Model\ChannelPricingLogEntryInterface;
use Sylius\Core\PriceHistory\Processor\ProductLowestPriceBeforeDiscountProcessorInterface;

final class ChannelPricingLogEntryEventListener
{
    public function __construct(private ProductLowestPriceBeforeDiscountProcessorInterface $lowestPriceProcessor)
    {
    }

    public function postPersist(LifecycleEventArgs $event): void
    {
        /** @var ChannelPricingLogEntryInterface $entity */
        $entity = $event->getObject();

        if (!$entity instanceof ChannelPricingLogEntryInterface) {
            return;
        }

        /** @var ChannelPricingInterface $channelPricing */
        $channelPricing = $entity->getChannelPricing();

        $this->lowestPriceProcessor->process($channelPricing);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\PriceHistory\EventListener\ChannelPricingLogEntryEventListener::class, false)) {
    class_alias(ChannelPricingLogEntryEventListener::class, \Sylius\Bundle\CoreBundle\PriceHistory\EventListener\ChannelPricingLogEntryEventListener::class);
}
