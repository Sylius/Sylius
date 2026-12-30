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

namespace Tests\Sylius\Taxonomy\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Taxonomy\Model\Taxon;
use Sylius\Taxonomy\Symfony\DependencyInjection\SyliusTaxonomyExtension;
use Sylius\Taxonomy\Symfony\SyliusTaxonomyBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusTaxonomyBundle::class)]
#[CoversClass(SyliusTaxonomyExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusTaxonomyBundle())->build($container);

        (new SyliusTaxonomyExtension())->load([[
            'resources' => ['taxon' => ['classes' => ['model' => 'Sylius\Component\Taxonomy\Model\Taxon']]],
        ]], $container);

        self::assertSame(Taxon::class, $container->getParameter('sylius.model.taxon.class'));
    }
}
