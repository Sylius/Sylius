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

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CalculatorChoiceType extends AbstractType
{
    /** @param array<string, string> $calculators */
    public function __construct(private readonly array $calculators)
    {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefaults([
                'choices' => array_flip($this->calculators),
            ])
        ;
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_shipping_calculator_choice';
    }
}

if (!class_exists(\Sylius\Bundle\ShippingBundle\Form\Type\CalculatorChoiceType::class, false)) {
    class_alias(CalculatorChoiceType::class, \Sylius\Bundle\ShippingBundle\Form\Type\CalculatorChoiceType::class);
}
