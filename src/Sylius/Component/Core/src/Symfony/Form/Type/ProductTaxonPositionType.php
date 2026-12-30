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

namespace Sylius\Core\Symfony\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;

final class ProductTaxonPositionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('id', IntegerType::class)
            ->add('position', IntegerType::class)
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_product_taxon_position';
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\Type\ProductTaxonPositionType::class, false)) {
    class_alias(ProductTaxonPositionType::class, \Sylius\Bundle\CoreBundle\Form\Type\ProductTaxonPositionType::class);
}
