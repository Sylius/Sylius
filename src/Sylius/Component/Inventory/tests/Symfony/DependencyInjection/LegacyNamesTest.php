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

namespace Tests\Sylius\Inventory\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Inventory\Model\InventoryUnit;
use Sylius\Inventory\Symfony\DependencyInjection\SyliusInventoryExtension;
use Sylius\Inventory\Symfony\SyliusInventoryBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusInventoryBundle::class)]
#[CoversClass(SyliusInventoryExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusInventoryBundle())->build($container);

        (new SyliusInventoryExtension())->load([[
            'resources' => ['inventory_unit' => ['classes' => ['model' => 'Sylius\Component\Inventory\Model\InventoryUnit']]],
        ]], $container);

        self::assertSame(InventoryUnit::class, $container->getParameter('sylius.model.inventory_unit.class'));
    }
}
