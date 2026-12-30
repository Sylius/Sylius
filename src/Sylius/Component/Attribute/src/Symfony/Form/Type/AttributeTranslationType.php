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

namespace Sylius\Attribute\Symfony\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

abstract class AttributeTranslationType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'sylius.form.attribute.name',
            ])
        ;
    }
}

if (!class_exists(\Sylius\Bundle\AttributeBundle\Form\Type\AttributeTranslationType::class, false)) {
    class_alias(AttributeTranslationType::class, \Sylius\Bundle\AttributeBundle\Form\Type\AttributeTranslationType::class);
}
