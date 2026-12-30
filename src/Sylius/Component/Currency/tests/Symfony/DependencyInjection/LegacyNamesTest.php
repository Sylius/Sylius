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

namespace Tests\Sylius\Currency\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Currency\Model\Currency;
use Sylius\Currency\Symfony\DependencyInjection\SyliusCurrencyExtension;
use Sylius\Currency\Symfony\SyliusCurrencyBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusCurrencyBundle::class)]
#[CoversClass(SyliusCurrencyExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusCurrencyBundle())->build($container);

        (new SyliusCurrencyExtension())->load([[
            'resources' => ['currency' => ['classes' => ['model' => 'Sylius\Component\Currency\Model\Currency']]],
        ]], $container);

        self::assertSame(Currency::class, $container->getParameter('sylius.model.currency.class'));
    }
}
