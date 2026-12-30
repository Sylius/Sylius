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

namespace Sylius\Core\Installer\Setup;

use Doctrine\Persistence\ObjectManager;
use Sylius\Component\Addressing\Model\CountryInterface;
use Sylius\Component\Currency\Model\CurrencyInterface;
use Sylius\Component\Locale\Model\LocaleInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Sylius\Resource\Factory\FactoryInterface;

final class ChannelSetup implements ChannelSetupInterface
{
    /**
     * @param RepositoryInterface<ChannelInterface> $channelRepository
     * @param FactoryInterface<ChannelInterface> $channelFactory
     */
    public function __construct(
        private RepositoryInterface $channelRepository,
        private FactoryInterface $channelFactory,
        private ObjectManager $channelManager,
    ) {
    }

    public function setup(
        LocaleInterface $locale,
        CurrencyInterface $currency,
        ?CountryInterface $country = null,
    ): void {
        /** @var ChannelInterface|null $channel */
        $channel = $this->channelRepository->findOneBy([]);

        if (null === $channel) {
            /** @var ChannelInterface $channel */
            $channel = $this->channelFactory->createNew();
            $channel->setCode('default');
            $channel->setName('Default');
            $channel->setTaxCalculationStrategy('order_items_based');

            $this->channelManager->persist($channel);
        }

        $channel->addCurrency($currency);
        $channel->setBaseCurrency($currency);
        $channel->addLocale($locale);
        $channel->setDefaultLocale($locale);

        if (null !== $country) {
            $channel->addCountry($country);
        }

        $this->channelManager->flush();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Installer\Setup\ChannelSetup::class, false)) {
    class_alias(ChannelSetup::class, \Sylius\Bundle\CoreBundle\Installer\Setup\ChannelSetup::class);
}
