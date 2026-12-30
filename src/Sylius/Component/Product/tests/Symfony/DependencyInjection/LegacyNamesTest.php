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

namespace Tests\Sylius\Product\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Product\Model\Product;
use Sylius\Product\Symfony\DependencyInjection\SyliusProductExtension;
use Sylius\Product\Symfony\SyliusProductBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusProductBundle::class)]
#[CoversClass(SyliusProductExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusProductBundle())->build($container);

        (new SyliusProductExtension())->load([[
            'resources' => ['product' => ['classes' => ['model' => 'Sylius\Component\Product\Model\Product']]],
        ]], $container);

        self::assertSame(Product::class, $container->getParameter('sylius.model.product.class'));
    }
}
