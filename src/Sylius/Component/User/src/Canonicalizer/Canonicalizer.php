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

final class Canonicalizer implements CanonicalizerInterface
{
    public function canonicalize(?string $string): ?string
    {
        return null === $string ? null : mb_convert_case($string, \MB_CASE_LOWER, mb_detect_encoding($string) ?: null);
    }
}

if (!class_exists(\Sylius\Component\User\Canonicalizer\Canonicalizer::class, false)) {
    class_alias(Canonicalizer::class, \Sylius\Component\User\Canonicalizer\Canonicalizer::class);
}
