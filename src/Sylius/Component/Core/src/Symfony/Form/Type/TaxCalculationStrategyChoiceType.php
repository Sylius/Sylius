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
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TaxCalculationStrategyChoiceType extends AbstractType
{
    /** @param array<string, string> $strategies */
    public function __construct(private array $strategies)
    {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefaults([
                'choices' => array_flip($this->strategies),
            ])
        ;
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_tax_calculation_strategy_choice';
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\Type\TaxCalculationStrategyChoiceType::class, false)) {
    class_alias(TaxCalculationStrategyChoiceType::class, \Sylius\Bundle\CoreBundle\Form\Type\TaxCalculationStrategyChoiceType::class);
}
