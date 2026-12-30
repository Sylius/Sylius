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

namespace Sylius\Abstraction\LegacyNames\Doctrine;

use Doctrine\Persistence\Mapping\ClassMetadata;
use Doctrine\Persistence\Mapping\Driver\MappingDriver;
use Doctrine\Persistence\Mapping\MappingException;

/**
 * Tells that the former names of the models are managed when the new ones are.
 *
 * It never loads anything: the metadata of a former name take the real name of the class as soon as
 * they are created, and are then loaded by the driver of the new name.
 *
 * @internal
 */
final readonly class LegacyNamesDriver implements MappingDriver
{
    /** @param array<string, class-string> $names The new names of the models, indexed by the former ones */
    public function __construct(
        private MappingDriver $driver,
        private array $names,
    ) {
    }

    public function loadMetadataForClass(string $className, ClassMetadata $metadata): void
    {
        throw new MappingException(sprintf('The class "%s" has been renamed, its mapping is the one of its new name.', $className));
    }

    /** @return list<class-string> */
    public function getAllClassNames(): array
    {
        return [];
    }

    public function isTransient(string $className): bool
    {
        return !isset($this->names[$className]) || $this->driver->isTransient($this->names[$className]);
    }
}
