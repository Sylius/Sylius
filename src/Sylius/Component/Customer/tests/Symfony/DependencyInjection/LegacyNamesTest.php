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

namespace Tests\Sylius\Customer\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Customer\Model\Customer;
use Sylius\Customer\Symfony\DependencyInjection\SyliusCustomerExtension;
use Sylius\Customer\Symfony\SyliusCustomerBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusCustomerBundle::class)]
#[CoversClass(SyliusCustomerExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusCustomerBundle())->build($container);

        (new SyliusCustomerExtension())->load([[
            'resources' => ['customer' => ['classes' => ['model' => 'Sylius\Component\Customer\Model\Customer']]],
        ]], $container);

        self::assertSame(Customer::class, $container->getParameter('sylius.model.customer.class'));
    }
}
