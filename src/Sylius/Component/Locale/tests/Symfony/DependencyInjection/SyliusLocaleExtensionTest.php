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

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use PHPUnit\Framework\Attributes\Test;
use Sylius\Locale\Attribute\AsLocaleContext;
use Sylius\Locale\Symfony\DependencyInjection\SyliusLocaleExtension;
use Symfony\Component\DependencyInjection\Definition;
use Tests\Sylius\Locale\Symfony\Stub\LocaleContextStub;

final class SyliusLocaleExtensionTest extends AbstractExtensionTestCase
{
    #[Test]
    public function it_autoconfigures_locale_context_with_attribute(): void
    {
        $this->container->setDefinition(
            'acme.locale_context_with_attribute',
            (new Definition())
                ->setClass(LocaleContextStub::class)
                ->setAutoconfigured(true),
        );

        $this->load();
        $this->compile();

        $this->assertContainerBuilderHasServiceDefinitionWithTag(
            'acme.locale_context_with_attribute',
            AsLocaleContext::SERVICE_TAG,
            ['priority' => 15],
        );
    }

    protected function getContainerExtensions(): array
    {
        return [new SyliusLocaleExtension()];
    }
}
