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

namespace Sylius\Core\PriceHistory\Remover;

interface ChannelPricingLogEntriesRemoverInterface
{
    public function remove(int $fromDays): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\PriceHistory\Remover\ChannelPricingLogEntriesRemoverInterface::class, false)) {
    class_alias(ChannelPricingLogEntriesRemoverInterface::class, \Sylius\Bundle\CoreBundle\PriceHistory\Remover\ChannelPricingLogEntriesRemoverInterface::class);
}
