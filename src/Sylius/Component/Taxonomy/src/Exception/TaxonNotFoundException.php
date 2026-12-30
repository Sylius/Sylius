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

namespace Sylius\Taxonomy\Exception;

final class TaxonNotFoundException extends \RuntimeException
{
    public static function withCode(string $code): self
    {
        return new self(sprintf('Taxon with code "%s" could not be found.', $code));
    }
}

if (!class_exists(\Sylius\Component\Taxonomy\Exception\TaxonNotFoundException::class, false)) {
    class_alias(TaxonNotFoundException::class, \Sylius\Component\Taxonomy\Exception\TaxonNotFoundException::class);
}
