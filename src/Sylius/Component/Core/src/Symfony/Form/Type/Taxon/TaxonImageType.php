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

namespace Sylius\Core\Symfony\Form\Type\Taxon;

use Sylius\Core\Symfony\Form\Type\ImageType;

final class TaxonImageType extends ImageType
{
    public function getBlockPrefix(): string
    {
        return 'sylius_taxon_image';
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\Type\Taxon\TaxonImageType::class, false)) {
    class_alias(TaxonImageType::class, \Sylius\Bundle\CoreBundle\Form\Type\Taxon\TaxonImageType::class);
}
