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

namespace Sylius\Taxonomy\Generator;

use Sylius\Taxonomy\Model\TaxonInterface;

interface TaxonSlugGeneratorInterface
{
    public function generate(TaxonInterface $taxon, ?string $locale = null): string;
}

if (!interface_exists(\Sylius\Component\Taxonomy\Generator\TaxonSlugGeneratorInterface::class, false)) {
    class_alias(TaxonSlugGeneratorInterface::class, \Sylius\Component\Taxonomy\Generator\TaxonSlugGeneratorInterface::class);
}
