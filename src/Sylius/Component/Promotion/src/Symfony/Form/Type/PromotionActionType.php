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

namespace Sylius\Promotion\Symfony\Form\Type;

use Symfony\Component\Form\FormBuilderInterface;

final class PromotionActionType extends AbstractConfigurablePromotionElementType
{
    public function buildForm(FormBuilderInterface $builder, array $options = []): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('type', PromotionActionChoiceType::class, [
                'label' => 'sylius.form.promotion_action.type',
                'attr' => [
                    'data-form-collection' => 'update',
                ],
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_promotion_action';
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Form\Type\PromotionActionType::class, false)) {
    class_alias(PromotionActionType::class, \Sylius\Bundle\PromotionBundle\Form\Type\PromotionActionType::class);
}
