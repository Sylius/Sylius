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

use Sylius\Component\Addressing\Model\CountryInterface;
use Sylius\Component\Currency\Model\CurrencyInterface;
use Sylius\Component\Locale\Model\LocaleInterface;

interface ChannelSetupInterface
{
    public function setup(
        LocaleInterface $locale,
        CurrencyInterface $currency,
        ?CountryInterface $country = null,
    ): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Installer\Setup\ChannelSetupInterface::class, false)) {
    class_alias(ChannelSetupInterface::class, \Sylius\Bundle\CoreBundle\Installer\Setup\ChannelSetupInterface::class);
}
