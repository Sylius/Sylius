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

namespace Sylius\Core\Model;

use Doctrine\Common\Collections\Collection;

interface ImagesAwareInterface
{
    /**
     * @return Collection<array-key, ImageInterface>
     */
    public function getImages(): Collection;

    /**
     * @return Collection<array-key, ImageInterface>
     */
    public function getImagesByType(string $type): Collection;

    public function hasImages(): bool;

    public function hasImage(ImageInterface $image): bool;

    public function addImage(ImageInterface $image): void;

    public function removeImage(ImageInterface $image): void;
}

if (!interface_exists(\Sylius\Component\Core\Model\ImagesAwareInterface::class, false)) {
    class_alias(ImagesAwareInterface::class, \Sylius\Component\Core\Model\ImagesAwareInterface::class);
}
