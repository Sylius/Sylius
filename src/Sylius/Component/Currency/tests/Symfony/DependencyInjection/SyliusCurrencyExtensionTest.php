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

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use PHPUnit\Framework\Attributes\Test;
use Sylius\Currency\Attribute\AsCurrencyContext;
use Sylius\Currency\Symfony\DependencyInjection\SyliusCurrencyExtension;
use Symfony\Component\DependencyInjection\Definition;
use Tests\Sylius\Currency\Symfony\Stub\CurrencyContextStub;

final class SyliusCurrencyExtensionTest extends AbstractExtensionTestCase
{
    #[Test]
    public function it_autoconfigures_currency_context_with_attribute(): void
    {
        $this->container->setDefinition(
            'acme.currency_context_with_attribute',
            (new Definition())
                ->setClass(CurrencyContextStub::class)
                ->setAutoconfigured(true),
        );

        $this->load();
        $this->compile();

        $this->assertContainerBuilderHasServiceDefinitionWithTag(
            'acme.currency_context_with_attribute',
            AsCurrencyContext::SERVICE_TAG,
            ['priority' => 15],
        );
    }

    protected function getContainerExtensions(): array
    {
        return [new SyliusCurrencyExtension()];
    }
}
