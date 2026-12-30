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

namespace Sylius\Shipping\Symfony\Form\Type;

use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Sylius\Shipping\Model\ShippingCategoryInterface;
use Symfony\Bridge\Doctrine\Form\DataTransformer\CollectionToArrayTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ShippingCategoryChoiceType extends AbstractType
{
    /** @param RepositoryInterface<ShippingCategoryInterface> $shippingCategoryRepository */
    public function __construct(private RepositoryInterface $shippingCategoryRepository)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if ($options['multiple']) {
            $builder->addModelTransformer(new CollectionToArrayTransformer());
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'choices' => fn (Options $options) => $this->shippingCategoryRepository->findAll(),
            'choice_value' => 'code',
            'choice_label' => 'name',
            'choice_translation_domain' => false,
        ]);
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_shipping_category_choice';
    }
}

if (!class_exists(\Sylius\Bundle\ShippingBundle\Form\Type\ShippingCategoryChoiceType::class, false)) {
    class_alias(ShippingCategoryChoiceType::class, \Sylius\Bundle\ShippingBundle\Form\Type\ShippingCategoryChoiceType::class);
}
