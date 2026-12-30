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

use Sylius\Resource\Model\AbstractTranslation;

class CatalogPromotionTranslation extends AbstractTranslation implements CatalogPromotionTranslationInterface
{
    /** @var mixed */
    protected $id;

    protected ?string $label = null;

    protected ?string $description = null;

    public function getId()
    {
        return $this->id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): void
    {
        $this->label = $label;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
}

if (!class_exists(\Sylius\Component\Promotion\Model\CatalogPromotionTranslation::class, false)) {
    class_alias(CatalogPromotionTranslation::class, \Sylius\Component\Promotion\Model\CatalogPromotionTranslation::class);
}
