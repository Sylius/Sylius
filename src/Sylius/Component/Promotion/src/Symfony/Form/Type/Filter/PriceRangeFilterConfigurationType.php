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

namespace Sylius\Promotion\Symfony\Form\Type\Filter;

use Sylius\Bundle\MoneyBundle\Form\Type\MoneyType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Type;

final class PriceRangeFilterConfigurationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('min', MoneyType::class, [
                'required' => false,
                'constraints' => [
                    new Type(type: 'numeric', groups: ['sylius']),
                ],
                'currency' => $options['currency'],
            ])
            ->add('max', MoneyType::class, [
                'required' => false,
                'constraints' => [
                    new Type(type: 'numeric', groups: ['sylius']),
                ],
                'currency' => $options['currency'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setRequired('currency')
            ->setAllowedTypes('currency', 'string')
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_promotion_action_filter_price_range_configuration';
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Form\Type\Filter\PriceRangeFilterConfigurationType::class, false)) {
    class_alias(PriceRangeFilterConfigurationType::class, \Sylius\Bundle\PromotionBundle\Form\Type\Filter\PriceRangeFilterConfigurationType::class);
}
