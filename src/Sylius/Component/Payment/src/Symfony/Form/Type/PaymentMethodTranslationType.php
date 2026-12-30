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

namespace Sylius\Payment\Symfony\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class PaymentMethodTranslationType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'sylius.form.payment_method.name',
            ])
            ->add('description', TextareaType::class, [
                'required' => false,
                'label' => 'sylius.form.payment_method.description',
            ])
            ->add('instructions', TextareaType::class, [
                'required' => false,
                'label' => 'sylius.form.payment_method.instructions',
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_payment_method_translation';
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Form\Type\PaymentMethodTranslationType::class, false)) {
    class_alias(PaymentMethodTranslationType::class, \Sylius\Bundle\PaymentBundle\Form\Type\PaymentMethodTranslationType::class);
}
