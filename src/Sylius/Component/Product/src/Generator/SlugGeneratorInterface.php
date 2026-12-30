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

namespace Sylius\Product\Generator;

interface SlugGeneratorInterface
{
    public function generate(string $name): string;
}

if (!interface_exists(\Sylius\Component\Product\Generator\SlugGeneratorInterface::class, false)) {
    class_alias(SlugGeneratorInterface::class, \Sylius\Component\Product\Generator\SlugGeneratorInterface::class);
}
