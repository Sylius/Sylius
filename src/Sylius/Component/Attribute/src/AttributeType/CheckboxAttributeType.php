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

namespace Sylius\Attribute\AttributeType;

use Sylius\Attribute\Model\AttributeValueInterface;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class CheckboxAttributeType implements AttributeTypeInterface
{
    public const TYPE = 'checkbox';

    public function getStorageType(): string
    {
        return AttributeValueInterface::STORAGE_BOOLEAN;
    }

    public function getType(): string
    {
        return self::TYPE;
    }

    public function validate(
        AttributeValueInterface $attributeValue,
        ExecutionContextInterface $context,
        array $configuration,
    ): void {
    }
}

if (!class_exists(\Sylius\Component\Attribute\AttributeType\CheckboxAttributeType::class, false)) {
    class_alias(CheckboxAttributeType::class, \Sylius\Component\Attribute\AttributeType\CheckboxAttributeType::class);
}
