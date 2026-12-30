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

class TaxonImage extends Image implements TaxonImageInterface
{
}

if (!class_exists(\Sylius\Component\Core\Model\TaxonImage::class, false)) {
    class_alias(TaxonImage::class, \Sylius\Component\Core\Model\TaxonImage::class);
}
