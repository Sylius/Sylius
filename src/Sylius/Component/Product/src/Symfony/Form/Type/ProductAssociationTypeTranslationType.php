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

namespace Sylius\Product\Symfony\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class ProductAssociationTypeTranslationType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'sylius.form.product_association_type.name',
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_product_association_type_translation';
    }
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Form\Type\ProductAssociationTypeTranslationType::class, false)) {
    class_alias(ProductAssociationTypeTranslationType::class, \Sylius\Bundle\ProductBundle\Form\Type\ProductAssociationTypeTranslationType::class);
}
