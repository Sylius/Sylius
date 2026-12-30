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

/** The new names of the classes, indexed by the former ones that are kept until Sylius 3.0 */
return [
    'Sylius\Bundle\TaxonomyBundle\DependencyInjection\Configuration' => 'Sylius\Taxonomy\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\TaxonomyBundle\DependencyInjection\SyliusTaxonomyExtension' => 'Sylius\Taxonomy\Symfony\DependencyInjection\SyliusTaxonomyExtension',
    'Sylius\Bundle\TaxonomyBundle\Doctrine\ORM\TaxonRepository' => 'Sylius\Taxonomy\Doctrine\ORM\TaxonRepository',
    'Sylius\Bundle\TaxonomyBundle\Form\Type\TaxonAutocompleteChoiceType' => 'Sylius\Taxonomy\Symfony\Form\Type\TaxonAutocompleteChoiceType',
    'Sylius\Bundle\TaxonomyBundle\Form\Type\TaxonPositionType' => 'Sylius\Taxonomy\Symfony\Form\Type\TaxonPositionType',
    'Sylius\Bundle\TaxonomyBundle\Form\Type\TaxonTranslationType' => 'Sylius\Taxonomy\Symfony\Form\Type\TaxonTranslationType',
    'Sylius\Bundle\TaxonomyBundle\Form\Type\TaxonType' => 'Sylius\Taxonomy\Symfony\Form\Type\TaxonType',
    'Sylius\Bundle\TaxonomyBundle\Provider\TaxonTreeProvider' => 'Sylius\Taxonomy\Provider\TaxonTreeProvider',
    'Sylius\Bundle\TaxonomyBundle\Repository\TaxonTreeRepository' => 'Sylius\Taxonomy\Doctrine\ORM\TaxonTreeRepository',
    'Sylius\Bundle\TaxonomyBundle\Repository\TaxonTreeRepositoryInterface' => 'Sylius\Taxonomy\Repository\TaxonTreeRepositoryInterface',
    'Sylius\Bundle\TaxonomyBundle\SyliusTaxonomyBundle' => 'Sylius\Taxonomy\Symfony\SyliusTaxonomyBundle',
    'Sylius\Bundle\TaxonomyBundle\Validator\Constraints\TaxonParentRelation' => 'Sylius\Taxonomy\Symfony\Validator\Constraints\TaxonParentRelation',
    'Sylius\Bundle\TaxonomyBundle\Validator\Constraints\TaxonParentRelationValidator' => 'Sylius\Taxonomy\Symfony\Validator\Constraints\TaxonParentRelationValidator',
    'Sylius\Component\Taxonomy\Exception\TaxonNotFoundException' => 'Sylius\Taxonomy\Exception\TaxonNotFoundException',
    'Sylius\Component\Taxonomy\Factory\TaxonFactory' => 'Sylius\Taxonomy\Factory\TaxonFactory',
    'Sylius\Component\Taxonomy\Factory\TaxonFactoryInterface' => 'Sylius\Taxonomy\Factory\TaxonFactoryInterface',
    'Sylius\Component\Taxonomy\Generator\TaxonSlugGenerator' => 'Sylius\Taxonomy\Generator\TaxonSlugGenerator',
    'Sylius\Component\Taxonomy\Generator\TaxonSlugGeneratorInterface' => 'Sylius\Taxonomy\Generator\TaxonSlugGeneratorInterface',
    'Sylius\Component\Taxonomy\Model\Taxon' => 'Sylius\Taxonomy\Model\Taxon',
    'Sylius\Component\Taxonomy\Model\TaxonInterface' => 'Sylius\Taxonomy\Model\TaxonInterface',
    'Sylius\Component\Taxonomy\Model\TaxonTranslation' => 'Sylius\Taxonomy\Model\TaxonTranslation',
    'Sylius\Component\Taxonomy\Model\TaxonTranslationInterface' => 'Sylius\Taxonomy\Model\TaxonTranslationInterface',
    'Sylius\Component\Taxonomy\Model\TaxonsAwareInterface' => 'Sylius\Taxonomy\Model\TaxonsAwareInterface',
    'Sylius\Component\Taxonomy\Provider\TaxonTreeProviderInterface' => 'Sylius\Taxonomy\Provider\TaxonTreeProviderInterface',
    'Sylius\Component\Taxonomy\Repository\TaxonRepositoryInterface' => 'Sylius\Taxonomy\Repository\TaxonRepositoryInterface',
];
