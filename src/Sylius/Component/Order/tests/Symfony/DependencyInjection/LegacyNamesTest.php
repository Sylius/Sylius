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

namespace Tests\Sylius\Order\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Order\Model\Order;
use Sylius\Order\Symfony\DependencyInjection\SyliusOrderExtension;
use Sylius\Order\Symfony\SyliusOrderBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusOrderBundle::class)]
#[CoversClass(SyliusOrderExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusOrderBundle())->build($container);

        (new SyliusOrderExtension())->load([[
            'resources' => ['order' => ['classes' => ['model' => 'Sylius\Component\Order\Model\Order']]],
        ]], $container);

        self::assertSame(Order::class, $container->getParameter('sylius.model.order.class'));
    }
}
