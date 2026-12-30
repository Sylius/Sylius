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

namespace Sylius\Component\Core\Uploader;

class_exists(\Sylius\Core\Uploader\ImageUploader::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Uploader\ImageUploader" instead. */
    class ImageUploader extends \Sylius\Core\Uploader\ImageUploader
    {
    }
}
