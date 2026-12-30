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

namespace Sylius\Attribute\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsAttributeType
{
    public const SERVICE_TAG = 'sylius.attribute.type';

    public function __construct(
        private string $type,
        private string $label,
        private string $formType,
        private int $priority = 0,
        private ?string $configurationFormType = null,
    ) {
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getFormType(): string
    {
        return $this->formType;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function getConfigurationFormType(): ?string
    {
        return $this->configurationFormType;
    }
}

if (!class_exists(\Sylius\Bundle\AttributeBundle\Attribute\AsAttributeType::class, false)) {
    class_alias(AsAttributeType::class, \Sylius\Bundle\AttributeBundle\Attribute\AsAttributeType::class);
}
