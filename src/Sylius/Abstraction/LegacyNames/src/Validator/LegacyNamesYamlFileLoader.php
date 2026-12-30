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

namespace Sylius\Abstraction\LegacyNames\Validator;

use Symfony\Component\Validator\Mapping\ClassMetadata;
use Symfony\Component\Validator\Mapping\Loader\YamlFileLoader;

/** @internal */
final class LegacyNamesYamlFileLoader extends YamlFileLoader
{
    /** @param array<string, string> $legacyNames The former names, indexed by the new ones */
    public function __construct(
        string $file,
        private readonly array $legacyNames,
    ) {
        parent::__construct($file);
    }

    public function loadClassMetadata(ClassMetadata $metadata): bool
    {
        $legacyName = $this->legacyNames[$metadata->getClassName()] ?? null;
        if (null === $legacyName || !in_array($legacyName, $this->getMappedClasses(), true)) {
            return false;
        }

        // The original loader already applies the constraints configured for the new name
        $classes = $this->classes;
        $this->classes = [$metadata->getClassName() => $classes[$legacyName]];

        try {
            return parent::loadClassMetadata($metadata);
        } finally {
            $this->classes = $classes;
        }
    }
}
