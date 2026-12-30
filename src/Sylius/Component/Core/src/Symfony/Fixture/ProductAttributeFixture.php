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

namespace Sylius\Core\Symfony\Fixture;

use Doctrine\Persistence\ObjectManager;
use Sylius\Core\Fixture\Factory\ExampleFactoryInterface;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;

class ProductAttributeFixture extends AbstractResourceFixture
{
    /** @var string[] */
    private array $attributeTypes;

    /** @param array<string, mixed> $attributeTypes */
    public function __construct(ObjectManager $objectManager, ExampleFactoryInterface $exampleFactory, array $attributeTypes)
    {
        parent::__construct($objectManager, $exampleFactory);

        $this->attributeTypes = array_keys($attributeTypes);
    }

    public function getName(): string
    {
        return 'product_attribute';
    }

    protected function configureResourceNode(ArrayNodeDefinition $resourceNode): void
    {
        $resourceNode
            ->children()
                ->scalarNode('name')->cannotBeEmpty()->end()
                ->scalarNode('code')->cannotBeEmpty()->end()
                ->booleanNode('translatable')->defaultTrue()->end()
                ->enumNode('type')->values($this->attributeTypes)->cannotBeEmpty()->end()
                ->variableNode('configuration')->end()
                ->variableNode('translations')->cannotBeEmpty()->defaultValue([])->end()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Fixture\ProductAttributeFixture::class, false)) {
    class_alias(ProductAttributeFixture::class, \Sylius\Bundle\CoreBundle\Fixture\ProductAttributeFixture::class);
}
