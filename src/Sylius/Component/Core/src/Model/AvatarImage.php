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

class AvatarImage extends Image implements AvatarImageInterface
{
}

if (!class_exists(\Sylius\Component\Core\Model\AvatarImage::class, false)) {
    class_alias(AvatarImage::class, \Sylius\Component\Core\Model\AvatarImage::class);
}
