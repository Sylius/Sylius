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

namespace Sylius\Bundle\ProductBundle\Form\EventSubscriber;

use Sylius\Component\Product\Model\ProductInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Validator\Constraints\IsFalse;
use Webmozart\Assert\Assert;

final class ConfigurableProductSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::PRE_SET_DATA => 'preSetData',
        ];
    }

    public function preSetData(FormEvent $event): void
    {
        $product = $event->getData();

        /** @var ProductInterface $product */
        Assert::isInstanceOf($product, ProductInterface::class);

        if (!$product->isConfigurable() || $product->hasVariants()) {
            return;
        }

        $product->setEnabled(false);

        $event->getForm()->add('enabled', CheckboxType::class, [
            'constraints' => [
                new IsFalse(
                    message: 'sylius.product.enabled.configurable_without_variants',
                    groups: ['sylius'],
                ),
            ],
            'label' => 'sylius.form.product.enabled',
            'required' => false,
        ]);
    }
}
