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

namespace Sylius\Shipping\Symfony\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class ShippingMethodTranslationType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'sylius.form.shipping_method.name',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'sylius.form.shipping_method.description',
                'required' => false,
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_shipping_method_translation';
    }
}

if (!class_exists(\Sylius\Bundle\ShippingBundle\Form\Type\ShippingMethodTranslationType::class, false)) {
    class_alias(ShippingMethodTranslationType::class, \Sylius\Bundle\ShippingBundle\Form\Type\ShippingMethodTranslationType::class);
}
