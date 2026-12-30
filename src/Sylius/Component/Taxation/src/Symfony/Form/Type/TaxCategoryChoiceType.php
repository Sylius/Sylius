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

namespace Sylius\Taxation\Symfony\Form\Type;

use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Sylius\Taxation\Model\TaxCategoryInterface;
use Symfony\Bridge\Doctrine\Form\DataTransformer\CollectionToArrayTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TaxCategoryChoiceType extends AbstractType
{
    /** @param RepositoryInterface<TaxCategoryInterface> $taxCategoryRepository */
    public function __construct(private RepositoryInterface $taxCategoryRepository)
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
            'choices' => fn (Options $options) => $this->taxCategoryRepository->findAll(),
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
        return 'sylius_tax_category_choice';
    }
}

if (!class_exists(\Sylius\Bundle\TaxationBundle\Form\Type\TaxCategoryChoiceType::class, false)) {
    class_alias(TaxCategoryChoiceType::class, \Sylius\Bundle\TaxationBundle\Form\Type\TaxCategoryChoiceType::class);
}
