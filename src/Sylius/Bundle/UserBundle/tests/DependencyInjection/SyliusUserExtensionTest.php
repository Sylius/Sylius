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

namespace Tests\Sylius\Bundle\UserBundle\DependencyInjection;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\Attributes\Test;
use Sylius\Bundle\UserBundle\DependencyInjection\SyliusUserExtension;
use Sylius\Bundle\UserBundle\EventListener\UserLastLoginSubscriber;
use Sylius\Component\User\Model\User;
use Sylius\Resource\Factory\Factory;
use Symfony\Component\DependencyInjection\Compiler\ResolveChildDefinitionsPass;
use Symfony\Component\DependencyInjection\Compiler\ResolveNamedArgumentsPass;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\Security\Http\Authentication\DefaultAuthenticationFailureHandler;

final class SyliusUserExtensionTest extends AbstractExtensionTestCase
{
    #[Test]
    public function it_creates_default_resource_factory_by_default(): void
    {
        $this->load([
            'resources' => [
                'admin' => [
                    'user' => [],
                ],
            ],
        ]);

        $factoryDefinition = $this->container->getDefinition('sylius.factory.admin_user');

        Assert::assertSame(Factory::class, $factoryDefinition->getClass());
    }

    #[Test]
    public function it_creates_last_login_subscriber_for_each_user_type(): void
    {
        $this->load([
            'resources' => [
                'admin' => [
                    'user' => [
                        'login_tracking_interval' => 'P1D',
                        'classes' => [
                            'model' => 'AdminUserClass',
                        ],
                    ],
                ],
                'custom' => [],
            ],
        ]);

        $adminLastLoginSubscriber = $this->container->getDefinition('sylius.listener.admin_user_last_login');
        Assert::assertSame(UserLastLoginSubscriber::class, $adminLastLoginSubscriber->getClass());
        Assert::assertSame('AdminUserClass', $adminLastLoginSubscriber->getArgument(1));
        Assert::assertEquals('P1D', $adminLastLoginSubscriber->getArgument(2));

        $customLastLoginSubscriber = $this->container->getDefinition('sylius.listener.custom_user_last_login');
        Assert::assertSame(UserLastLoginSubscriber::class, $customLastLoginSubscriber->getClass());
        Assert::assertSame(User::class, $customLastLoginSubscriber->getArgument(1));
        Assert::assertNull($customLastLoginSubscriber->getArgument(2));
    }

    #[Test]
    public function it_passes_the_translator_to_the_authentication_failure_handler(): void
    {
        $this->container->register('security.authentication.success_handler')->setAbstract(true);
        $this->container
            ->register('security.authentication.failure_handler', DefaultAuthenticationFailureHandler::class)
            ->setAbstract(true)
            ->setArguments([new Reference('http_kernel'), new Reference('security.http_utils'), [], new Reference('logger'), null])
        ;

        $this->load([
            'resources' => [
                'admin' => [
                    'user' => [],
                ],
            ],
        ]);

        (new ResolveChildDefinitionsPass())->process($this->container);
        (new ResolveNamedArgumentsPass())->process($this->container);

        $failureHandler = $this->container->getDefinition('sylius.authentication.failure_handler');

        Assert::assertEquals(new Reference('translator'), $failureHandler->getArgument(4));
    }

    #[Test]
    public function it_creates_default_resetting_token_parameters_for_each_user_type(): void
    {
        $this->load([
            'resources' => [
                'admin' => [
                    'user' => [],
                ],
                'shop' => [
                    'user' => [],
                ],
            ],
        ]);

        Assert::assertSame('P1D', $this->container->getParameter('sylius.admin_user.token.password_reset.ttl'));
        Assert::assertSame('P1D', $this->container->getParameter('sylius.shop_user.token.password_reset.ttl'));
    }

    #[Test]
    public function it_creates_custom_resetting_token_parameters_for_each_user_type(): void
    {
        $this->load([
            'resources' => [
                'admin' => [
                    'user' => [
                        'resetting' => [
                            'token' => [
                                'ttl' => 'P5D',
                            ],
                        ],
                    ],
                ],
                'shop' => [
                    'user' => [
                        'resetting' => [
                            'token' => [
                                'ttl' => 'P2D',
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        Assert::assertSame('P5D', $this->container->getParameter('sylius.admin_user.token.password_reset.ttl'));
        Assert::assertSame('P2D', $this->container->getParameter('sylius.shop_user.token.password_reset.ttl'));
    }

    protected function getContainerExtensions(): array
    {
        return [
            new SyliusUserExtension(),
        ];
    }
}
