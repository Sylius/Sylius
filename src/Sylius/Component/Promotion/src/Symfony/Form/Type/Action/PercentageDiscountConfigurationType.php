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

namespace Sylius\Promotion\Symfony\Form\Type\Action;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PercentType;
use Symfony\Component\Form\FormBuilderInterface;

final class PercentageDiscountConfigurationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('percentage', PercentType::class, [
                'label' => 'sylius.form.promotion_action.percentage_discount_configuration.percentage',
                'html5' => true,
                'scale' => 2,
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_promotion_action_percentage_discount_configuration';
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Form\Type\Action\PercentageDiscountConfigurationType::class, false)) {
    class_alias(PercentageDiscountConfigurationType::class, \Sylius\Bundle\PromotionBundle\Form\Type\Action\PercentageDiscountConfigurationType::class);
}
