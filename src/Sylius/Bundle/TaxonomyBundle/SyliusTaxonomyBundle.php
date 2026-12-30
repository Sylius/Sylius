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

namespace Sylius\Bundle\TaxonomyBundle;

class_exists(\Sylius\Taxonomy\Symfony\SyliusTaxonomyBundle::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Taxonomy\Symfony\SyliusTaxonomyBundle" instead. */
    final class SyliusTaxonomyBundle extends \Sylius\Taxonomy\Symfony\SyliusTaxonomyBundle
    {
    }
}
