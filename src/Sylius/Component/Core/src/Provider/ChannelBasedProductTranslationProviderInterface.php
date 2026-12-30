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

namespace Sylius\Core\Provider;

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ProductInterface;
use Sylius\Core\Model\ProductTranslationInterface;

interface ChannelBasedProductTranslationProviderInterface
{
    public function provide(ProductInterface $product, ChannelInterface $channel): ?ProductTranslationInterface;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Provider\ChannelBasedProductTranslationProviderInterface::class, false)) {
    class_alias(ChannelBasedProductTranslationProviderInterface::class, \Sylius\Bundle\CoreBundle\Provider\ChannelBasedProductTranslationProviderInterface::class);
}
