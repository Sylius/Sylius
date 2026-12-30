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

interface AttributeTypeInterface
{
    public function getStorageType(): string;

    public function getType(): string;

    /** @param array<string, mixed> $configuration */
    public function validate(
        AttributeValueInterface $attributeValue,
        ExecutionContextInterface $context,
        array $configuration,
    ): void;
}

if (!interface_exists(\Sylius\Component\Attribute\AttributeType\AttributeTypeInterface::class, false)) {
    class_alias(AttributeTypeInterface::class, \Sylius\Component\Attribute\AttributeType\AttributeTypeInterface::class);
}
