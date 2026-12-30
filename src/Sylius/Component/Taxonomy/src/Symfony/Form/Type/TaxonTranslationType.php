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

namespace Sylius\Taxonomy\Symfony\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class TaxonTranslationType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'sylius.form.taxon.name',
            ])
            ->add('slug', TextType::class, [
                'label' => 'sylius.form.taxon.slug',
            ])
            ->add('description', TextareaType::class, [
                'required' => false,
                'label' => 'sylius.form.taxon.description',
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_taxon_translation';
    }
}

if (!class_exists(\Sylius\Bundle\TaxonomyBundle\Form\Type\TaxonTranslationType::class, false)) {
    class_alias(TaxonTranslationType::class, \Sylius\Bundle\TaxonomyBundle\Form\Type\TaxonTranslationType::class);
}
