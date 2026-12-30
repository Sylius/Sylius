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

namespace Sylius\Abstraction\LegacyNames\Form;

use Symfony\Component\Form\FormExtensionInterface;
use Symfony\Component\Form\FormTypeExtensionInterface;
use Symfony\Component\Form\FormTypeGuesserInterface;
use Symfony\Component\Form\FormTypeInterface;

/** @internal */
final class LegacyFormExtension implements FormExtensionInterface
{
    /** @var array<string, string> */
    private readonly array $legacyNames;

    /** @param array<string, string> $names */
    public function __construct(
        private readonly FormExtensionInterface $extension,
        private readonly array $names,
    ) {
        $this->legacyNames = array_flip($names);
    }

    public function getType(string $name): FormTypeInterface
    {
        return $this->extension->getType($this->getOtherName($name) ?? $name);
    }

    public function hasType(string $name): bool
    {
        $otherName = $this->getOtherName($name);

        return null !== $otherName && $this->extension->hasType($otherName);
    }

    /** @return FormTypeExtensionInterface[] */
    public function getTypeExtensions(string $name): array
    {
        $legacyName = $this->legacyNames[$name] ?? null;
        if (null === $legacyName) {
            return [];
        }

        // The form registry already applies the extensions registered with the new name, some of them may declare both
        $extensions = $this->extension->getTypeExtensions($name);

        return array_values(array_filter(
            $this->extension->getTypeExtensions($legacyName),
            static fn (FormTypeExtensionInterface $extension): bool => !in_array($extension, $extensions, true),
        ));
    }

    public function hasTypeExtensions(string $name): bool
    {
        return isset($this->legacyNames[$name]) && $this->extension->hasTypeExtensions($this->legacyNames[$name]);
    }

    public function getTypeGuesser(): ?FormTypeGuesserInterface
    {
        return null;
    }

    /**
     * The type is registered with its former name when the application configures the class of its service with this name.
     */
    private function getOtherName(string $name): ?string
    {
        return $this->names[$name] ?? $this->legacyNames[$name] ?? null;
    }
}
