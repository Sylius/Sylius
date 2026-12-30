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
use Sylius\Shipping\Model\ShipmentInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class ShipmentType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('state', ChoiceType::class, [
                'choices' => [
                    'sylius.form.shipment.states.cart' => ShipmentInterface::STATE_CART,
                    'sylius.form.shipment.states.ready' => ShipmentInterface::STATE_READY,
                    'sylius.form.shipment.states.shipped' => ShipmentInterface::STATE_SHIPPED,
                    'sylius.form.shipment.states.cancelled' => ShipmentInterface::STATE_CANCELLED,
                ],
                'label' => 'sylius.form.shipment.state',
            ])
            ->add('tracking', TextType::class, [
                'label' => 'sylius.form.shipment.tracking_code',
                'required' => false,
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_shipment';
    }
}

if (!class_exists(\Sylius\Bundle\ShippingBundle\Form\Type\ShipmentType::class, false)) {
    class_alias(ShipmentType::class, \Sylius\Bundle\ShippingBundle\Form\Type\ShipmentType::class);
}
