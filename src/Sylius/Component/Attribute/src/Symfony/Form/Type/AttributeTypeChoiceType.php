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

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class AttributeTypeChoiceType extends AbstractType
{
    /** @param array<string, string> $attributeTypes */
    public function __construct(private array $attributeTypes)
    {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'choices' => array_flip($this->attributeTypes),
            'choice_translation_domain' => false,
        ]);
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_attribute_type_choice';
    }
}

if (!class_exists(\Sylius\Bundle\AttributeBundle\Form\Type\AttributeTypeChoiceType::class, false)) {
    class_alias(AttributeTypeChoiceType::class, \Sylius\Bundle\AttributeBundle\Form\Type\AttributeTypeChoiceType::class);
}
