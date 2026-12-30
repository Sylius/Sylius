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

namespace Sylius\Core\Symfony\Form\Type\Checkout;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;

final class CompleteType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('notes', TextareaType::class, [
            'label' => 'sylius.form.notes',
            'required' => false,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_checkout_complete';
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\Type\Checkout\CompleteType::class, false)) {
    class_alias(CompleteType::class, \Sylius\Bundle\CoreBundle\Form\Type\Checkout\CompleteType::class);
}
