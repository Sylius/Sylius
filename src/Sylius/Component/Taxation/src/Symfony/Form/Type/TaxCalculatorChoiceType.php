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

namespace Sylius\Taxation\Symfony\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TaxCalculatorChoiceType extends AbstractType
{
    /** @param array<string, string> $calculators */
    public function __construct(private array $calculators)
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
        return 'sylius_tax_calculator_choice';
    }
}

if (!class_exists(\Sylius\Bundle\TaxationBundle\Form\Type\TaxCalculatorChoiceType::class, false)) {
    class_alias(TaxCalculatorChoiceType::class, \Sylius\Bundle\TaxationBundle\Form\Type\TaxCalculatorChoiceType::class);
}
