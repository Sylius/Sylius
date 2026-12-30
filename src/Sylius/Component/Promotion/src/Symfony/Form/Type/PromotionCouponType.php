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

use Sylius\Bundle\ResourceBundle\Form\EventSubscriber\AddCodeFormSubscriber;
use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;

final class PromotionCouponType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('usageLimit', IntegerType::class, [
                'label' => 'sylius.form.promotion_coupon.usage_limit',
                'required' => false,
                'attr' => ['min' => 1],
            ])
            ->add('expiresAt', DateType::class, [
                'label' => 'sylius.form.promotion_coupon.expires_at',
                'widget' => 'single_text',
                'placeholder' => ['year' => '-', 'month' => '-', 'day' => '-'],
                'required' => false,
            ])
            ->add('trackUsage', CheckboxType::class, [
                'label' => 'sylius.form.promotion_coupon.track_usage',
                'help' => 'sylius.form.promotion_coupon.track_usage_details',
                'required' => false,
            ])
            ->addEventSubscriber(new AddCodeFormSubscriber())
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_promotion_coupon';
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Form\Type\PromotionCouponType::class, false)) {
    class_alias(PromotionCouponType::class, \Sylius\Bundle\PromotionBundle\Form\Type\PromotionCouponType::class);
}
