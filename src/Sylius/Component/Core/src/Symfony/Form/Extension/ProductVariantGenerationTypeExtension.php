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

namespace Sylius\Core\Symfony\Form\Extension;

use Sylius\Bundle\ProductBundle\Form\Type\ProductVariantGenerationType;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Symfony\Form\Type\ChannelCollectionType;
use Sylius\Core\Symfony\Form\Type\Product\ChannelPricingType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

final class ProductVariantGenerationTypeExtension extends AbstractTypeExtension
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event): void {
            $productVariant = $event->getData();

            $event->getForm()->add('channelPricings', ChannelCollectionType::class, [
                'entry_type' => ChannelPricingType::class,
                'entry_options' => fn (ChannelInterface $channel) => [
                    'channel' => $channel,
                    'product_variant' => $productVariant,
                ],
                'label' => 'sylius.form.variant.price',
            ]);
        });
    }

    public static function getExtendedTypes(): iterable
    {
        return [ProductVariantGenerationType::class];
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\Extension\ProductVariantGenerationTypeExtension::class, false)) {
    class_alias(ProductVariantGenerationTypeExtension::class, \Sylius\Bundle\CoreBundle\Form\Extension\ProductVariantGenerationTypeExtension::class);
}
