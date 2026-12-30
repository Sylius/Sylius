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

namespace Tests\Sylius\Order\Symfony\DependencyInjection\Compiler;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractCompilerPassTestCase;
use Matthias\SymfonyDependencyInjectionTest\PhpUnit\DefinitionHasTagConstraint;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\Test;
use Sylius\Order\Context\CartContextInterface;
use Sylius\Order\Symfony\DependencyInjection\Compiler\RegisterCartContextsPass;
use Sylius\Order\Symfony\DependencyInjection\Compiler\TagResettableCartContextsPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Contracts\Service\ResetInterface;

#[AllowMockObjectsWithoutExpectations]
final class TagResettableCartContextsPassTest extends AbstractCompilerPassTestCase
{
    #[Test]
    public function it_tags_resetting_cart_contexts_with_kernel_reset(): void
    {
        $reset = $this->createMock(ResetInterface::class);

        $this->container->setDefinition(
            'acme.cart_context_resetting',
            (new Definition())
                ->setClass($reset::class)
                ->setAutoconfigured(true)
                ->addTag(RegisterCartContextsPass::CART_CONTEXT_SERVICE_TAG),
        );

        $this->compile();

        $this->assertContainerBuilderHasServiceDefinitionWithTag(
            'acme.cart_context_resetting',
            'kernel.reset',
            ['method' => 'reset'],
        );
    }

    #[Test]
    public function it_tags_only_if_service_implements_resetting_cart_context(): void
    {
        $cartContext = $this->createMock(CartContextInterface::class);

        $this->container->setDefinition(
            'acme.cart_context',
            (new Definition())
                ->setClass($cartContext::class)
                ->setAutoconfigured(true)
                ->addTag(RegisterCartContextsPass::CART_CONTEXT_SERVICE_TAG),
        );

        $this->compile();

        $definition = $this->container->findDefinition('acme.cart_context');

        self::assertThat($definition, self::logicalNot(new DefinitionHasTagConstraint('kernel.reset', ['method' => 'reset'])));
    }

    #[Test]
    public function it_tags_only_if_service_is_tagged_as_cart_context(): void
    {
        $reset = $this->createMock(ResetInterface::class);

        $this->container->setDefinition(
            'acme.cart_context_resetting',
            (new Definition())
                ->setClass($reset::class)
                ->setAutoconfigured(true),
        );

        $this->compile();

        $definition = $this->container->findDefinition('acme.cart_context_resetting');

        self::assertThat($definition, self::logicalNot(new DefinitionHasTagConstraint('kernel.reset', ['method' => 'reset'])));
    }

    #[Test]
    public function it_prevents_from_tagging_cart_context_when_already_tagged_as_kernel_reset(): void
    {
        $reset = $this->createMock(ResetInterface::class);

        $this->container->setDefinition(
            'acme.cart_context_resetting',
            (new Definition())
                ->setClass($reset::class)
                ->setAutoconfigured(true)
                ->addTag(RegisterCartContextsPass::CART_CONTEXT_SERVICE_TAG),
        );
        $this->container->registerForAutoconfiguration(ResetInterface::class)->addTag('kernel.reset', ['method' => 'reset']);

        $this->compile();

        $this->assertCount(1, $this->container->getDefinition('acme.cart_context_resetting')->getTag('kernel.reset'));
    }

    protected function registerCompilerPass(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new TagResettableCartContextsPass());
    }
}
