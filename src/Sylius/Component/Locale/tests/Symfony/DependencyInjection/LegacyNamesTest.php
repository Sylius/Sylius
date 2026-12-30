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

namespace Tests\Sylius\Locale\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Locale\Model\Locale;
use Sylius\Locale\Symfony\DependencyInjection\SyliusLocaleExtension;
use Sylius\Locale\Symfony\SyliusLocaleBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusLocaleBundle::class)]
#[CoversClass(SyliusLocaleExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusLocaleBundle())->build($container);

        (new SyliusLocaleExtension())->load([[
            'resources' => ['locale' => ['classes' => ['model' => 'Sylius\Component\Locale\Model\Locale']]],
        ]], $container);

        self::assertSame(Locale::class, $container->getParameter('sylius.model.locale.class'));
    }
}
