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

use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Promotion\Model\PromotionInterface as BasePromotionInterface;
use Sylius\Resource\Model\VersionedInterface;

interface PromotionInterface extends BasePromotionInterface, ChannelsAwareInterface, VersionedInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Model\PromotionInterface::class, false)) {
    class_alias(PromotionInterface::class, \Sylius\Component\Core\Model\PromotionInterface::class);
}
