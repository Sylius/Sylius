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
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class ShipmentShipType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tracking', TextType::class, [
                'required' => false,
                'label' => 'sylius.form.shipment.tracking_code',
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_shipment_ship';
    }
}

if (!class_exists(\Sylius\Bundle\ShippingBundle\Form\Type\ShipmentShipType::class, false)) {
    class_alias(ShipmentShipType::class, \Sylius\Bundle\ShippingBundle\Form\Type\ShipmentShipType::class);
}
