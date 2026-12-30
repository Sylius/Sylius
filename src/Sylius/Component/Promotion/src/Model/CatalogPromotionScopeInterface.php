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

interface CatalogPromotionScopeInterface extends ResourceInterface
{
    public function setType(?string $type): void;

    public function getType(): ?string;

    /** @return array<string, mixed> */
    public function getConfiguration(): array;

    /** @param array<string, mixed> $configuration */
    public function setConfiguration(array $configuration): void;

    public function getCatalogPromotion(): ?CatalogPromotionInterface;

    public function setCatalogPromotion(?CatalogPromotionInterface $catalogPromotion): void;
}

if (!interface_exists(\Sylius\Component\Promotion\Model\CatalogPromotionScopeInterface::class, false)) {
    class_alias(CatalogPromotionScopeInterface::class, \Sylius\Component\Promotion\Model\CatalogPromotionScopeInterface::class);
}
