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

namespace Sylius\Core\PriceHistory\CommandHandler;

use Sylius\Core\Model\ChannelPricingInterface;
use Sylius\Core\PriceHistory\Command\ApplyLowestPriceOnChannelPricings;
use Sylius\Core\PriceHistory\Processor\ProductLowestPriceBeforeDiscountProcessorInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

final class ApplyLowestPriceOnChannelPricingsHandler
{
    /** @param RepositoryInterface<ChannelPricingInterface> $channelPricingRepository */
    public function __construct(
        private ProductLowestPriceBeforeDiscountProcessorInterface $productLowestPriceBeforeDiscountProcessor,
        private RepositoryInterface $channelPricingRepository,
    ) {
    }

    public function __invoke(ApplyLowestPriceOnChannelPricings $applyLowestPriceOnChannelPricings): void
    {
        /** @var ChannelPricingInterface[] $channelPricings */
        $channelPricings = $this->channelPricingRepository->findBy(
            ['id' => $applyLowestPriceOnChannelPricings->channelPricingIds],
        );

        foreach ($channelPricings as $channelPricing) {
            $this->productLowestPriceBeforeDiscountProcessor->process($channelPricing);
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\PriceHistory\CommandHandler\ApplyLowestPriceOnChannelPricingsHandler::class, false)) {
    class_alias(ApplyLowestPriceOnChannelPricingsHandler::class, \Sylius\Bundle\CoreBundle\PriceHistory\CommandHandler\ApplyLowestPriceOnChannelPricingsHandler::class);
}
