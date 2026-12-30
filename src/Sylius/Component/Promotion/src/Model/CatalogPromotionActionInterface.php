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

interface CatalogPromotionActionInterface extends ResourceInterface
{
    public function setType(?string $type): void;

    /** @param array<string, mixed> $configuration */
    public function setConfiguration(array $configuration): void;

    public function setCatalogPromotion(?CatalogPromotionInterface $catalogPromotion): void;

    public function getType(): ?string;

    /** @return array<string, mixed> */
    public function getConfiguration(): array;

    public function getCatalogPromotion(): ?CatalogPromotionInterface;
}

if (!interface_exists(\Sylius\Component\Promotion\Model\CatalogPromotionActionInterface::class, false)) {
    class_alias(CatalogPromotionActionInterface::class, \Sylius\Component\Promotion\Model\CatalogPromotionActionInterface::class);
}
