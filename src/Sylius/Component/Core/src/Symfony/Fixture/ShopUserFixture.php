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

class ShopUserFixture extends AbstractResourceFixture
{
    public function getName(): string
    {
        return 'shop_user';
    }

    protected function configureResourceNode(ArrayNodeDefinition $resourceNode): void
    {
        $resourceNode
            ->children()
                ->scalarNode('email')->cannotBeEmpty()->end()
                ->scalarNode('first_name')->cannotBeEmpty()->end()
                ->scalarNode('last_name')->cannotBeEmpty()->end()
                ->scalarNode('gender')->end()
                ->scalarNode('phone_number')->end()
                ->scalarNode('birthday')->end()
                ->booleanNode('enabled')->end()
                ->booleanNode('verified')->end()
                ->scalarNode('password')->cannotBeEmpty()->end()
                ->scalarNode('customer_group')->end()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Fixture\ShopUserFixture::class, false)) {
    class_alias(ShopUserFixture::class, \Sylius\Bundle\CoreBundle\Fixture\ShopUserFixture::class);
}
