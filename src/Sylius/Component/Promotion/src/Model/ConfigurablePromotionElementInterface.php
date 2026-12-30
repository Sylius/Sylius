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

namespace Sylius\Promotion\Model;

use Sylius\Resource\Model\ResourceInterface;

interface ConfigurablePromotionElementInterface extends ResourceInterface
{
    public function getType(): ?string;

    /** @return array<string, mixed> */
    public function getConfiguration(): array;

    public function getPromotion(): ?PromotionInterface;
}

if (!interface_exists(\Sylius\Component\Promotion\Model\ConfigurablePromotionElementInterface::class, false)) {
    class_alias(ConfigurablePromotionElementInterface::class, \Sylius\Component\Promotion\Model\ConfigurablePromotionElementInterface::class);
}
