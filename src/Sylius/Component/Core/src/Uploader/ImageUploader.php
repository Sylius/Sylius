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

namespace Sylius\Core\Uploader;

use Sylius\Core\Filesystem\Adapter\FilesystemAdapterInterface;
use Sylius\Core\Filesystem\Exception\FileNotFoundException;
use Sylius\Core\Generator\ImagePathGeneratorInterface;
use Sylius\Core\Model\ImageInterface;
use Symfony\Component\HttpFoundation\File\File;
use Webmozart\Assert\Assert;

class ImageUploader implements ImageUploaderInterface
{
    public function __construct(
        protected readonly FilesystemAdapterInterface $filesystem,
        protected readonly ImagePathGeneratorInterface $imagePathGenerator,
    ) {
    }

    public function upload(ImageInterface $image): void
    {
        if (!$image->hasFile()) {
            return;
        }

        /** @var File $file */
        $file = $image->getFile();

        Assert::isInstanceOf($file, File::class);

        if (null !== $image->getPath() && $this->filesystem->has($image->getPath())) {
            $this->remove($image->getPath());
        }

        do {
            $path = $this->imagePathGenerator->generate($image);
        } while ($this->isAdBlockingProne($path) || $this->filesystem->has($path));

        $image->setPath($path);

        $this->filesystem->write($image->getPath(), file_get_contents($file->getPathname()));
    }

    public function remove(string $path): bool
    {
        try {
            $this->filesystem->delete($path);
        } catch (FileNotFoundException) {
            return false;
        }

        return true;
    }

    /**
     * Will return true if the path is prone to be blocked by ad blockers
     */
    private function isAdBlockingProne(string $path): bool
    {
        return str_contains($path, 'ad');
    }
}

if (!class_exists(\Sylius\Component\Core\Uploader\ImageUploader::class, false)) {
    class_alias(ImageUploader::class, \Sylius\Component\Core\Uploader\ImageUploader::class);
}
