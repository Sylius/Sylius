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

namespace Sylius\Abstraction\LegacyNames\Serializer;

use Symfony\Component\Serializer\Mapping\ClassMetadata;
use Symfony\Component\Serializer\Mapping\ClassMetadataInterface;
use Symfony\Component\Serializer\Mapping\Loader\LoaderInterface;

/** @internal */
final readonly class LegacyNamesLoader implements LoaderInterface
{
    /** @param array<string, string> $legacyNames The former names, indexed by the new ones */
    public function __construct(
        private LoaderInterface $loader,
        private array $legacyNames,
    ) {
    }

    public function loadClassMetadata(ClassMetadataInterface $classMetadata): bool
    {
        $legacyName = $this->legacyNames[$classMetadata->getName()] ?? null;
        if (null === $legacyName) {
            return false;
        }

        // The attributes are shared, so that the file overrides the values that are already defined
        $legacyMetadata = new ClassMetadata($legacyName);
        foreach ($classMetadata->getAttributesMetadata() as $attributeMetadata) {
            $legacyMetadata->addAttributeMetadata($attributeMetadata);
        }

        if (!$this->loader->loadClassMetadata($legacyMetadata)) {
            return false;
        }

        foreach (array_diff_key($legacyMetadata->getAttributesMetadata(), $classMetadata->getAttributesMetadata()) as $attributeMetadata) {
            $classMetadata->addAttributeMetadata($attributeMetadata);
        }

        $discriminatorMapping = $legacyMetadata->getClassDiscriminatorMapping();
        if (null !== $discriminatorMapping) {
            $classMetadata->setClassDiscriminatorMapping($discriminatorMapping);
        }

        return true;
    }
}
