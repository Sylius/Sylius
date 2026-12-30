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

namespace Sylius\Bundle\CoreBundle\Installer\Setup;

use Sylius\Component\Addressing\Model\CountryInterface;
use Sylius\Component\Locale\Model\LocaleInterface;
use Sylius\Currency\Model\CurrencyInterface;

interface ChannelSetupInterface
{
    public function setup(
        LocaleInterface $locale,
        CurrencyInterface $currency,
        ?CountryInterface $country = null,
    ): void;
}
