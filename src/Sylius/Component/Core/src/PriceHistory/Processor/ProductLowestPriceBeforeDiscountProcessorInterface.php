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

use Sylius\Core\Model\ChannelPricingInterface;

interface ProductLowestPriceBeforeDiscountProcessorInterface
{
    public function process(ChannelPricingInterface $channelPricing): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\PriceHistory\Processor\ProductLowestPriceBeforeDiscountProcessorInterface::class, false)) {
    class_alias(ProductLowestPriceBeforeDiscountProcessorInterface::class, \Sylius\Bundle\CoreBundle\PriceHistory\Processor\ProductLowestPriceBeforeDiscountProcessorInterface::class);
}
