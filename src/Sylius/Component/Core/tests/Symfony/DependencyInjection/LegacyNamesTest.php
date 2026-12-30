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

namespace Tests\Sylius\Core\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Core\Model\ProductImage;
use Sylius\Core\Symfony\DependencyInjection\SyliusCoreExtension;
use Sylius\Core\Symfony\SyliusCoreBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusCoreBundle::class)]
#[CoversClass(SyliusCoreExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test', 'kernel.secret' => 'secret']));
        (new SyliusCoreBundle())->build($container);

        (new SyliusCoreExtension())->load([[
            'resources' => ['product_image' => ['classes' => ['model' => 'Sylius\Component\Core\Model\ProductImage']]],
        ]], $container);

        self::assertSame(ProductImage::class, $container->getParameter('sylius.model.product_image.class'));
    }
}
