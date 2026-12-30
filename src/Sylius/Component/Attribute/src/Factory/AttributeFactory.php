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

namespace Sylius\Attribute\Factory;

use Sylius\Attribute\AttributeType\AttributeTypeInterface;
use Sylius\Attribute\Model\AttributeInterface;
use Sylius\Component\Registry\ServiceRegistryInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of AttributeInterface
 *
 * @implements AttributeFactoryInterface<T>
 */
final class AttributeFactory implements AttributeFactoryInterface
{
    /** @param FactoryInterface<T> $factory */
    public function __construct(
        private FactoryInterface $factory,
        private ServiceRegistryInterface $attributeTypesRegistry,
    ) {
    }

    public function createNew(): AttributeInterface
    {
        return $this->factory->createNew();
    }

    public function createTyped(string $type): AttributeInterface
    {
        /** @var AttributeTypeInterface $attributeType */
        $attributeType = $this->attributeTypesRegistry->get($type);

        /** @var AttributeInterface $attribute */
        $attribute = $this->factory->createNew();
        $attribute->setType($type);
        $attribute->setStorageType($attributeType->getStorageType());

        return $attribute;
    }
}

if (!class_exists(\Sylius\Component\Attribute\Factory\AttributeFactory::class, false)) {
    class_alias(AttributeFactory::class, \Sylius\Component\Attribute\Factory\AttributeFactory::class);
}
