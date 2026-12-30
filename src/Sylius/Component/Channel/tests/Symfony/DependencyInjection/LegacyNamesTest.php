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

namespace Tests\Sylius\Channel\Symfony\DependencyInjection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Channel\Model\Channel;
use Sylius\Channel\Symfony\DependencyInjection\SyliusChannelExtension;
use Sylius\Channel\Symfony\SyliusChannelBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

#[CoversClass(SyliusChannelBundle::class)]
#[CoversClass(SyliusChannelExtension::class)]
final class LegacyNamesTest extends TestCase
{
    #[Test]
    public function it_resolves_the_former_names_of_the_configuration(): void
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.bundles' => [], 'kernel.debug' => false, 'kernel.environment' => 'test']));
        (new SyliusChannelBundle())->build($container);

        (new SyliusChannelExtension())->load([[
            'resources' => ['channel' => ['classes' => ['model' => 'Sylius\Component\Channel\Model\Channel']]],
        ]], $container);

        self::assertSame(Channel::class, $container->getParameter('sylius.model.channel.class'));
    }
}
