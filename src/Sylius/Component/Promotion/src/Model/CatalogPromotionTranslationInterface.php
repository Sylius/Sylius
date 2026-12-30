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
use Sylius\Resource\Model\TranslationInterface;

interface CatalogPromotionTranslationInterface extends ResourceInterface, TranslationInterface
{
    public function getLabel(): ?string;

    public function setLabel(?string $label): void;

    public function getDescription(): ?string;

    public function setDescription(?string $description): void;
}

if (!interface_exists(\Sylius\Component\Promotion\Model\CatalogPromotionTranslationInterface::class, false)) {
    class_alias(CatalogPromotionTranslationInterface::class, \Sylius\Component\Promotion\Model\CatalogPromotionTranslationInterface::class);
}
