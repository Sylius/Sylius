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

interface ImageAwareInterface
{
    public function getImage(): ?ImageInterface;

    public function setImage(?ImageInterface $image): void;
}

if (!interface_exists(\Sylius\Component\Core\Model\ImageAwareInterface::class, false)) {
    class_alias(ImageAwareInterface::class, \Sylius\Component\Core\Model\ImageAwareInterface::class);
}
