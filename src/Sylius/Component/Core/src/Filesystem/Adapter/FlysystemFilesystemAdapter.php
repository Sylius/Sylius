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

namespace Sylius\Core\Filesystem\Adapter;

use League\Flysystem\FilesystemOperator;
use Sylius\Core\Filesystem\Exception\FileNotFoundException;

final class FlysystemFilesystemAdapter implements FilesystemAdapterInterface
{
    public function __construct(private FilesystemOperator $filesystem)
    {
    }

    public function has(string $location): bool
    {
        return $this->filesystem->fileExists($location);
    }

    public function write(string $location, string $content): void
    {
        $this->filesystem->write($location, $content);
    }

    public function delete(string $location): void
    {
        if (!$this->has($location)) {
            throw new FileNotFoundException($location);
        }

        $this->filesystem->delete($location);
    }
}

if (!class_exists(\Sylius\Component\Core\Filesystem\Adapter\FlysystemFilesystemAdapter::class, false)) {
    class_alias(FlysystemFilesystemAdapter::class, \Sylius\Component\Core\Filesystem\Adapter\FlysystemFilesystemAdapter::class);
}
