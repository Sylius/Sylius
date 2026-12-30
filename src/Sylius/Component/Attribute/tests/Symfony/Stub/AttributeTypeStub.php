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

namespace Tests\Sylius\Attribute\Symfony\Stub;

use Sylius\Attribute\Attribute\AsAttributeType;
use Sylius\Attribute\AttributeType\AttributeTypeInterface;
use Sylius\Attribute\Model\AttributeValueInterface;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[AsAttributeType(type: 'test', label: 'Test', formType: 'SomeFormType', priority: 15)]
final class AttributeTypeStub implements AttributeTypeInterface
{
    public function getStorageType(): string
    {
        return '';
    }

    public function getType(): string
    {
        return '';
    }

    public function validate(AttributeValueInterface $attributeValue, ExecutionContextInterface $context, array $configuration): void
    {
    }
}
