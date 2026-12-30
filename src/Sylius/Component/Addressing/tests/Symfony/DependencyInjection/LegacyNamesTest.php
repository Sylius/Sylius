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

namespace Tests\Sylius\Addressing\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Addressing\Model\Address;
use Sylius\Addressing\Symfony\DependencyInjection\SyliusAddressingExtension;
use Sylius\Addressing\Symfony\SyliusAddressingBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusAddressingBundle::class)]
#[CoversClass(SyliusAddressingExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusAddressingBundle())->build($container);

        (new SyliusAddressingExtension())->load([[
            'resources' => ['address' => ['classes' => ['model' => 'Sylius\Component\Addressing\Model\Address']]],
        ]], $container);

        self::assertSame(Address::class, $container->getParameter('sylius.model.address.class'));
    }
}
