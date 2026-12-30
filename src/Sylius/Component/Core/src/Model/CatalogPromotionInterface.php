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

namespace Sylius\Core\Model;

use Doctrine\Common\Collections\Collection;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Promotion\Model\CatalogPromotionInterface as BaseCatalogPromotionInterface;

interface CatalogPromotionInterface extends BaseCatalogPromotionInterface, ChannelsAwareInterface
{
    /**
     * @return Collection<array-key, ChannelInterface>
     */
    public function getChannels(): Collection;
}

if (!interface_exists(\Sylius\Component\Core\Model\CatalogPromotionInterface::class, false)) {
    class_alias(CatalogPromotionInterface::class, \Sylius\Component\Core\Model\CatalogPromotionInterface::class);
}
