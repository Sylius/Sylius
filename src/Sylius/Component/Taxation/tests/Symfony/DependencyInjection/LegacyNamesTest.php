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

namespace Tests\Sylius\Taxation\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Taxation\Model\TaxCategory;
use Sylius\Taxation\Symfony\DependencyInjection\SyliusTaxationExtension;
use Sylius\Taxation\Symfony\SyliusTaxationBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusTaxationBundle::class)]
#[CoversClass(SyliusTaxationExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusTaxationBundle())->build($container);

        (new SyliusTaxationExtension())->load([[
            'resources' => ['tax_category' => ['classes' => ['model' => 'Sylius\Component\Taxation\Model\TaxCategory']]],
        ]], $container);

        self::assertSame(TaxCategory::class, $container->getParameter('sylius.model.tax_category.class'));
    }
}
