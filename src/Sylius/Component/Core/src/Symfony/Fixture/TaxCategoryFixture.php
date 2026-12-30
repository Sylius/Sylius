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

use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;

class TaxCategoryFixture extends AbstractResourceFixture
{
    public function getName(): string
    {
        return 'tax_category';
    }

    protected function configureResourceNode(ArrayNodeDefinition $resourceNode): void
    {
        $resourceNode
            ->children()
                ->scalarNode('name')->cannotBeEmpty()->end()
                ->scalarNode('code')->cannotBeEmpty()->end()
                ->scalarNode('description')->cannotBeEmpty()->end()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Fixture\TaxCategoryFixture::class, false)) {
    class_alias(TaxCategoryFixture::class, \Sylius\Bundle\CoreBundle\Fixture\TaxCategoryFixture::class);
}
