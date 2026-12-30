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

namespace Sylius\User\Canonicalizer;

interface CanonicalizerInterface
{
    public function canonicalize(?string $string): ?string;
}

if (!interface_exists(\Sylius\Component\User\Canonicalizer\CanonicalizerInterface::class, false)) {
    class_alias(CanonicalizerInterface::class, \Sylius\Component\User\Canonicalizer\CanonicalizerInterface::class);
}
