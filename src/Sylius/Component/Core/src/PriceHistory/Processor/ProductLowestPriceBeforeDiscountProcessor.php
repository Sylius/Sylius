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

namespace Sylius\Core\PriceHistory\Processor;

use Sylius\Component\Channel\Repository\ChannelRepositoryInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ChannelPricingInterface;
use Sylius\Core\Model\ChannelPricingLogEntryInterface;
use Sylius\Core\Repository\ChannelPricingLogEntryRepositoryInterface;
use Webmozart\Assert\Assert;

final class ProductLowestPriceBeforeDiscountProcessor implements ProductLowestPriceBeforeDiscountProcessorInterface
{
    public function __construct(
        private ChannelPricingLogEntryRepositoryInterface $channelPricingLogEntryRepository,
        private ChannelRepositoryInterface $channelRepository,
    ) {
    }

    public function process(ChannelPricingInterface $channelPricing): void
    {
        if (!$this->isPromotionApplied($channelPricing)) {
            $channelPricing->setLowestPriceBeforeDiscount(null);

            return;
        }

        $latestLogEntry = $this->channelPricingLogEntryRepository->findLatestOneByChannelPricing($channelPricing);

        if ($latestLogEntry === null) {
            $channelPricing->setLowestPriceBeforeDiscount(null);

            return;
        }

        $channelCode = $channelPricing->getChannelCode();
        Assert::string($channelCode);

        /** @var ChannelInterface $channel */
        $channel = $this->channelRepository->findOneByCode($channelCode);

        if (
            !$channel instanceof ChannelInterface ||
            null === $channelPriceHistoryConfig = $channel->getChannelPriceHistoryConfig()
        ) {
            return;
        }

        $lowestPriceInPeriod = $this->findLowestPriceInPeriod(
            $latestLogEntry,
            $channelPriceHistoryConfig->getLowestPriceForDiscountedProductsCheckingPeriod(),
        );

        $channelPricing->setLowestPriceBeforeDiscount($lowestPriceInPeriod);
    }

    private function isPromotionApplied(ChannelPricingInterface $channelPricing): bool
    {
        return
            $channelPricing->getOriginalPrice() !== null &&
            $channelPricing->getPrice() < $channelPricing->getOriginalPrice()
        ;
    }

    private function findLowestPriceInPeriod(
        ChannelPricingLogEntryInterface $latestLogEntry,
        int $lowestPriceForDiscountedProductsCheckingPeriod,
    ): ?int {
        $loggedAt = new \DateTimeImmutable($latestLogEntry->getLoggedAt()->format('Y-m-d H:i:s'));

        $startDate = $loggedAt->sub(new \DateInterval(sprintf('P%sD', $lowestPriceForDiscountedProductsCheckingPeriod)));

        return $this
            ->channelPricingLogEntryRepository
            ->findLowestPriceInPeriod($latestLogEntry->getId(), $latestLogEntry->getChannelPricing(), $startDate)
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\PriceHistory\Processor\ProductLowestPriceBeforeDiscountProcessor::class, false)) {
    class_alias(ProductLowestPriceBeforeDiscountProcessor::class, \Sylius\Bundle\CoreBundle\PriceHistory\Processor\ProductLowestPriceBeforeDiscountProcessor::class);
}
