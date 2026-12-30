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

namespace Sylius\Core\Generator;

use Sylius\Core\Model\ImageInterface;

interface ImagePathGeneratorInterface
{
    /**
     * It needs to return a different value on each call, so that consumers don't end up in an infinite loop.
     */
    public function generate(ImageInterface $image): string;
}

if (!interface_exists(\Sylius\Component\Core\Generator\ImagePathGeneratorInterface::class, false)) {
    class_alias(ImagePathGeneratorInterface::class, \Sylius\Component\Core\Generator\ImagePathGeneratorInterface::class);
}
