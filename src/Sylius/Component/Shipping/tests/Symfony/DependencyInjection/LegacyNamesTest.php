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

namespace Tests\Sylius\Shipping\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Shipping\Model\Shipment;
use Sylius\Shipping\Symfony\DependencyInjection\SyliusShippingExtension;
use Sylius\Shipping\Symfony\SyliusShippingBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusShippingBundle::class)]
#[CoversClass(SyliusShippingExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusShippingBundle())->build($container);

        (new SyliusShippingExtension())->load([[
            'resources' => ['shipment' => ['classes' => ['model' => 'Sylius\Component\Shipping\Model\Shipment']]],
        ]], $container);

        self::assertSame(Shipment::class, $container->getParameter('sylius.model.shipment.class'));
    }
}
