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

namespace Sylius\Core\Exception;

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ProductVariantInterface;

final class MissingChannelConfigurationException extends \RuntimeException
{
    public function __construct(string $message, ?\Exception $previousException = null)
    {
        parent::__construct($message, 0, $previousException);
    }

    public static function createForProductVariantChannelPricing(ProductVariantInterface $productVariant, ChannelInterface $channel): self
    {
        return new self(sprintf('Product variant %s has no price defined for channel %s', $productVariant->getDescriptor(), $channel->getName()));
    }
}

if (!class_exists(\Sylius\Component\Core\Exception\MissingChannelConfigurationException::class, false)) {
    class_alias(MissingChannelConfigurationException::class, \Sylius\Component\Core\Exception\MissingChannelConfigurationException::class);
}
