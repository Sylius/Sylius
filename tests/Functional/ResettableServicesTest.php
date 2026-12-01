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

namespace Sylius\Tests\Functional;

use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Contracts\Service\ResetInterface;

final class ResettableServicesTest extends KernelTestCase
{
    /** Remove a service from this list once it gets the "kernel.reset" tag, see https://github.com/Sylius/Sylius/issues/19380 */
    private const KNOWN_UNTAGGED_SERVICES = [
        'sylius.context.cart.new_shop_based',
        'sylius.context.locale.request_header_based',
    ];

    #[Test]
    public function it_tags_every_resettable_sylius_service_with_kernel_reset(): void
    {
        $kernel = self::createKernel();
        $this->assertInstanceOf(Kernel::class, $kernel);

        $container = $this->buildContainerKeepingPrivateServices($kernel);

        $untaggedServices = [];
        foreach ($container->getDefinitions() as $id => $definition) {
            if ($definition->isAbstract() || $definition->isSynthetic() || !$definition->isShared()) {
                continue;
            }

            if ($definition->hasTag('kernel.reset') || $definition->hasTag('data_collector')) {
                continue;
            }

            $class = $container->getParameterBag()->resolveValue($definition->getClass() ?? $id);
            if (!is_string($class) || !str_starts_with($class, 'Sylius\\') || !is_a($class, ResetInterface::class, true)) {
                continue;
            }

            $untaggedServices[] = $id;
        }

        sort($untaggedServices);

        $this->assertSame(self::KNOWN_UNTAGGED_SERVICES, $untaggedServices);
    }

    private function buildContainerKeepingPrivateServices(Kernel $kernel): ContainerBuilder
    {
        $buildContainer = \Closure::bind(function (): ContainerBuilder {
            $this->initializeBundles();

            return $this->buildContainer();
        }, $kernel, Kernel::class);

        $container = $buildContainer();
        $container->getCompilerPassConfig()->setRemovingPasses([]);
        $container->getCompilerPassConfig()->setAfterRemovingPasses([]);
        $container->compile();

        return $container;
    }
}
