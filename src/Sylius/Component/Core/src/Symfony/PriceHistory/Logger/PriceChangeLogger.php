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

namespace Sylius\Core\Symfony\PriceHistory\Logger;

use Doctrine\Persistence\ObjectManager;
use Sylius\Core\Factory\ChannelPricingLogEntryFactoryInterface;
use Sylius\Core\Model\ChannelPricingInterface;
use Sylius\Core\PriceHistory\Logger\PriceChangeLoggerInterface;
use Symfony\Component\Clock\ClockInterface;
use Webmozart\Assert\Assert;

final class PriceChangeLogger implements PriceChangeLoggerInterface
{
    public function __construct(
        private ChannelPricingLogEntryFactoryInterface $logEntryFactory,
        private ObjectManager $logEntryManager,
        private ClockInterface $clock,
    ) {
    }

    public function log(ChannelPricingInterface $channelPricing): void
    {
        Assert::notNull($channelPricing->getPrice());

        $logEntry = $this->logEntryFactory->create(
            $channelPricing,
            \DateTime::createFromImmutable($this->clock->now()),
            $channelPricing->getPrice(),
            $channelPricing->getOriginalPrice(),
        );

        $this->logEntryManager->persist($logEntry);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\PriceHistory\Logger\PriceChangeLogger::class, false)) {
    class_alias(PriceChangeLogger::class, \Sylius\Bundle\CoreBundle\PriceHistory\Logger\PriceChangeLogger::class);
}
