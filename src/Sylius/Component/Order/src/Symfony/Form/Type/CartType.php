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

namespace Sylius\Order\Symfony\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;

class CartType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('items', CollectionType::class, [
                'entry_type' => CartItemType::class,
                'allow_add' => false,
                'allow_delete' => false,
                'by_reference' => false,
                'label' => 'sylius.form.cart.items',
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_cart';
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\Form\Type\CartType::class, false)) {
    class_alias(CartType::class, \Sylius\Bundle\OrderBundle\Form\Type\CartType::class);
}
