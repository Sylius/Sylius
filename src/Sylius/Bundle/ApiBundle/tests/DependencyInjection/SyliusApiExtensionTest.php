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

namespace Tests\Sylius\Bundle\ApiBundle\DependencyInjection;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use PHPUnit\Framework\Attributes\Test;
use Sylius\Bundle\ApiBundle\Attribute\AsDocumentationModifier;
use Sylius\Bundle\ApiBundle\Attribute\AsPaymentConfigurationProvider;
use Sylius\Bundle\ApiBundle\DependencyInjection\SyliusApiExtension;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\Model\PaymentInterface;
use Sylius\Component\Core\Model\ShipmentInterface;
use Symfony\Component\DependencyInjection\Definition;
use Tests\Sylius\Bundle\ApiBundle\Stub\DocumentationModifierStub;
use Tests\Sylius\Bundle\ApiBundle\Stub\PaymentConfigurationProviderStub;

final class SyliusApiExtensionTest extends AbstractExtensionTestCase
{
    #[Test]
    public function it_loads_swagger_integration_if_it_is_turned_on(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->setParameter('api_platform.swagger.api_keys', []);
        $this->load();

        $this->assertContainerBuilderHasService('sylius_api.open_api.documentation_modifier.accept_language_header');
    }

    #[Test]
    public function it_does_not_load_swagger_integration_if_it_is_turned_off(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load();

        $this->assertContainerBuilderNotHasService('sylius_api.open_api.documentation_modifier.accept_language_header');
    }

    #[Test]
    public function it_loads_filter_eager_loading_extension_restricted_operations_configuration_properly(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load([
            'filter_eager_loading_extension' => [
                'restricted_resources' => [
                    'FirstResourceClass' => [
                        'operations' => [
                            'shop_get' => [],
                            'admin_get' => null,
                        ],
                    ],
                    'SecondResourceClass' => [
                        'operations' => [
                            'shop_get' => false,
                        ],
                    ],
                ],
            ],
        ]);

        $this->assertContainerBuilderHasParameter(
            'sylius_api.filter_eager_loading_extension.restricted_resources',
            [
                'FirstResourceClass' => [
                    'operations' => [
                        'shop_get' => ['enabled' => true],
                        'admin_get' => ['enabled' => true],
                    ],
                ],
                'SecondResourceClass' => [
                    'operations' => [
                        'shop_get' => ['enabled' => false],
                    ],
                ],
            ],
        );
    }

    #[Test]
    public function it_loads_order_states_to_filter_out_parameter_properly(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load([
            'order_states_to_filter_out' => [
                OrderInterface::STATE_CART,
                OrderInterface::STATE_NEW,
            ],
        ]);

        $this->assertContainerBuilderHasParameter(
            'sylius_api.order_states_to_filter_out',
            [OrderInterface::STATE_CART, OrderInterface::STATE_NEW],
        );
    }

    #[Test]
    public function it_loads_operations_to_remove_properly(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load([
            'operations_to_remove' => [
                'sylius_api_shop_country_get',
                'sylius_api_shop_country_get_collection',
            ],
        ]);

        $this->assertContainerBuilderHasParameter(
            'sylius_api.operations_to_remove',
            [
                'sylius_api_shop_country_get',
                'sylius_api_shop_country_get_collection',
            ],
        );
    }

    #[Test]
    public function it_loads_default_filter_eager_loading_extension_restricted_operations_configuration_properly(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load();

        $this->assertContainerBuilderHasParameter('sylius_api.filter_eager_loading_extension.restricted_resources', []);
    }

    #[Test]
    public function it_forces_eager_loading_on_sylius_read_operations_by_default(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load();

        $this->assertContainerBuilderHasParameter('sylius_api.eager_loading.force_eager', true);
    }

    #[Test]
    public function it_loads_force_eager_configuration_properly(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load([
            'eager_loading' => [
                'force_eager' => false,
            ],
        ]);

        $this->assertContainerBuilderHasParameter('sylius_api.eager_loading.force_eager', false);
    }

    #[Test]
    public function it_prepends_configuration_with_api_platform_mapping(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load();

        $apiPlatformConfig = $this->container->getExtensionConfig('api_platform')[0];

        $this->assertSame($apiPlatformConfig['mapping']['paths'], [
            __DIR__ . '../../Resources/config/api_platform',
        ]);
    }

    #[Test]
    public function it_autoconfigures_documentation_modifier_with_attribute(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);
        $this->container->setDefinition(
            'acme.documentation_modifier_with_attribute',
            (new Definition())
                ->setClass(DocumentationModifierStub::class)
                ->setAutoconfigured(true),
        );

        $this->load();
        $this->compile();

        $this->assertContainerBuilderHasServiceDefinitionWithTag(
            'acme.documentation_modifier_with_attribute',
            AsDocumentationModifier::SERVICE_TAG,
            ['priority' => 15],
        );
    }

    #[Test]
    public function it_autoconfigures_payment_configuration_provider_with_attribute(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);
        $this->container->setDefinition(
            'acme.payment_configuration_provider_with_attribute',
            (new Definition())
                ->setClass(PaymentConfigurationProviderStub::class)
                ->setAutoconfigured(true),
        );

        $this->load();
        $this->compile();

        $this->assertContainerBuilderHasServiceDefinitionWithTag(
            'acme.payment_configuration_provider_with_attribute',
            AsPaymentConfigurationProvider::SERVICE_TAG,
            ['priority' => 5],
        );
    }

    protected function getContainerExtensions(): array
    {
        return [
            new SyliusApiExtension(),
        ];
    }

    #[Test]
    public function it_loads_payment_states_to_filter_out_parameter_properly(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load([
            'payment_states_to_filter_out' => [
                PaymentInterface::STATE_CART,
                PaymentInterface::STATE_NEW,
            ],
        ]);

        $this->assertContainerBuilderHasParameter(
            'sylius_api.payment_states_to_filter_out',
            [PaymentInterface::STATE_CART, PaymentInterface::STATE_NEW],
        );
    }

    #[Test]
    public function it_loads_shipment_states_to_filter_out_parameter_properly(): void
    {
        $this->container->setParameter('kernel.bundles_metadata', ['SyliusApiBundle' => ['path' => __DIR__ . '../..']]);

        $this->load([
            'shipment_states_to_filter_out' => [
                ShipmentInterface::STATE_CART,
                ShipmentInterface::STATE_READY,
            ],
        ]);

        $this->assertContainerBuilderHasParameter(
            'sylius_api.shipment_states_to_filter_out',
            [ShipmentInterface::STATE_CART, ShipmentInterface::STATE_READY],
        );
    }
}
