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

namespace Sylius\Tests\Api\Shop;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Sylius\Component\Product\Model\ProductInterface;
use Sylius\Tests\Api\JsonApiTestCase;
use Symfony\Component\HttpFoundation\Response;

final class ProductsTest extends JsonApiTestCase
{
    #[Test]
    public function it_preserves_query_param_when_redirecting_from_product_slug_to_product_code(): void
    {
        $this->loadFixturesFromFile('product/product_variant_with_original_price.yaml');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products-by-slug/mug?paramName=paramValue',
            server: self::CONTENT_TYPE_HEADER,
        );
        $response = $this->client->getResponse();

        $this->assertEquals('/api/v2/shop/products/MUG?paramName=paramValue', $response->headers->get(('Location')));
        $this->assertResponseCode($response, Response::HTTP_MOVED_PERMANENTLY);
    }

    #[Test]
    public function it_returns_not_found_response_when_getting_product_not_in_current_channel(): void
    {
        $this->loadFixturesFromFile('product/product_not_in_channel.yaml');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products/T_SHIRT',
            server: self::CONTENT_TYPE_HEADER,
        );

        $this->assertResponseCode($this->client->getResponse(), Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function it_returns_product_from_current_channel(): void
    {
        $this->loadFixturesFromFile('product/product_not_in_channel.yaml');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products/MUG',
            server: self::CONTENT_TYPE_HEADER,
        );

        $this->assertResponseCode($this->client->getResponse(), Response::HTTP_OK);
    }

    #[Test]
    public function it_returns_product_with_translations_in_default_locale(): void
    {
        $fixtures = $this->loadFixturesFromFile('product/product_with_many_locales.yaml');

        /** @var ProductInterface $product */
        $product = $fixtures['product_mug'];
        $this->client->request(
            method: 'GET',
            uri: sprintf('/api/v2/shop/products/%s', $product->getCode()),
            server: self::CONTENT_TYPE_HEADER,
        );

        $this->assertResponse(
            $this->client->getResponse(),
            'shop/product/get_product_with_default_locale_translation',
            Response::HTTP_OK,
        );
    }

    #[DataProvider('getGermanLocales')]
    #[Test]
    public function it_returns_product_with_translations_in_locale_from_header(string $germanLocale): void
    {
        $fixtures = $this->loadFixturesFromFile('product/product_with_many_locales.yaml');

        /** @var ProductInterface $product */
        $product = $fixtures['product_mug'];
        $this->client->request(
            method: 'GET',
            uri: sprintf('/api/v2/shop/products/%s', $product->getCode()),
            server: [
                'CONTENT_TYPE' => 'application/ld+json',
                'HTTP_ACCEPT' => 'application/ld+json',
                'HTTP_ACCEPT_LANGUAGE' => $germanLocale,
            ],
        );

        $this->assertResponse(
            $this->client->getResponse(),
            'shop/product/get_product_with_de_DE_locale_translation',
            Response::HTTP_OK,
        );
    }

    #[Test]
    public function it_returns_products_collection(): void
    {
        $this->loadFixturesFromFiles(['product/product_variant_with_original_price.yaml']);

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products',
            server: self::CONTENT_TYPE_HEADER,
        );

        $this->assertResponse(
            $this->client->getResponse(),
            'shop/product/get_products_collection_response',
            Response::HTTP_OK,
        );
    }

    #[Test]
    public function it_returns_products_collection_with_only_available_associations(): void
    {
        $this->loadFixturesFromFile('product/products_with_associations.yaml');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products',
            server: self::CONTENT_TYPE_HEADER,
        );

        $this->assertResponse(
            $this->client->getResponse(),
            'shop/product/get_products_collection_with_associations_response',
            Response::HTTP_OK,
        );
    }

    #[Test]
    public function it_returns_products_with_reviews(): void
    {
        $this->loadFixturesFromFiles(['channel/channel.yaml', 'product/product.yaml']);

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products',
            server: $this->headerBuilder()->withJsonLdContentType()->withJsonLdAccept()->build(),
        );

        $this->assertResponse(
            $this->client->getResponse(),
            'shop/product/get_products_with_reviews',
            Response::HTTP_OK,
        );
    }

    #[Test]
    public function it_returns_product_item_with_only_available_associations(): void
    {
        $this->loadFixturesFromFile('product/products_with_associations.yaml');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products/MUG',
            server: self::CONTENT_TYPE_HEADER,
        );

        $this->assertResponse(
            $this->client->getResponse(),
            'shop/product/get_product_with_associations',
            Response::HTTP_OK,
        );
    }

    #[Test]
    public function it_returns_enabled_product_item_when_all_its_associated_products_are_disabled(): void
    {
        $this->loadFixturesFromFile('product/product_with_only_disabled_associated_products.yaml');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products/KETTLE',
            server: self::CONTENT_TYPE_HEADER,
        );

        $this->assertResponseCode($this->client->getResponse(), Response::HTTP_OK);
    }

    #[Test]
    public function it_returns_associated_products_collection_by_association_type(): void
    {
        $this->loadFixturesFromFile('product/products_with_associations.yaml');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products?association[typeCode]=another_similar_products',
            server: self::CONTENT_TYPE_HEADER,
        );

        $this->assertResponse(
            $this->client->getResponse(),
            'shop/product/get_associated_products_by_type_collection',
            Response::HTTP_OK,
        );
    }

    #[Test]
    public function it_returns_associated_products_collection_by_association_owner(): void
    {
        $this->loadFixturesFromFile('product/products_with_associations.yaml');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products?association[ownerCode]=MUG',
            server: self::CONTENT_TYPE_HEADER,
        );

        $this->assertResponse(
            $this->client->getResponse(),
            'shop/product/get_associated_products_by_owner_collection',
            Response::HTTP_OK,
        );
    }

    #[DataProvider('getPolishLocales')]
    #[Test]
    public function it_returns_product_attributes_collection_with_translations_in_locale_from_header(
        string $polishLocale,
    ): void {
        $this->loadFixturesFromFiles(['channel/channel.yaml', 'product/product_attribute.yaml']);

        $this->client->request(
            method: 'GET',
            uri: sprintf('/api/v2/shop/products/%s/attributes', 'MUG_SW'),
            server: array_merge(self::CONTENT_TYPE_HEADER, ['HTTP_ACCEPT_LANGUAGE' => $polishLocale]),
        );

        $this->assertResponse(
            $this->client->getResponse(),
            'shop/product/get_product_attributes_collection_response',
        );
    }

    #[Test]
    public function it_returns_paginated_attributes_collection(): void
    {
        $this->loadFixturesFromFiles(['channel/channel.yaml', 'product/product_attribute.yaml']);

        $this->client->request(
            method: 'GET',
            uri: sprintf('/api/v2/shop/products/%s/attributes', 'MUG_SW'),
            parameters: ['itemsPerPage' => 2],
            server: array_merge(self::CONTENT_TYPE_HEADER, ['HTTP_ACCEPT_LANGUAGE' => 'pl_PL']),
        );

        $this->assertCount(2, json_decode($this->client->getResponse()->getContent(), true)['hydra:member']);
    }

    #[DataProvider('getTranslationNameOrders')]
    #[Test]
    public function it_returns_products_collection_sorted_by_translation_name_with_locale_code(
        string $direction,
        array $expectedNames,
    ): void {
        $this->loadFixturesFromFile('product/product_with_many_locales.yaml');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/products',
            parameters: [
                'order' => ['translation.name' => $direction],
                'localeCode for order' => ['translation.name' => 'en_US'],
            ],
            server: self::CONTENT_TYPE_HEADER,
        );

        $response = $this->client->getResponse();

        $this->assertResponseCode($response, Response::HTTP_OK);
        $this->assertSame(
            $expectedNames,
            array_column(json_decode($response->getContent(), true)['hydra:member'], 'name'),
        );
    }

    public static function getGermanLocales(): iterable
    {
        yield ['de_DE']; // Locale code syntax
        yield ['de-DE']; // RFC 4647 and RFC 3066
        yield ['DE-DE']; // RFC 4647 and RFC 3066
        yield ['de-de']; // RFC 4647 and RFC 3066
    }

    public static function getPolishLocales(): iterable
    {
        yield ['pl_PL']; // Locale code syntax
        yield ['pl-PL']; // RFC 4647 and RFC 3066
        yield ['PL-PL']; // RFC 4647 and RFC 3066
        yield ['pl-pl']; // RFC 4647 and RFC 3066
    }

    public static function getTranslationNameOrders(): iterable
    {
        yield 'ascending' => ['asc', ['Cup', 'Mug']];
        yield 'descending' => ['desc', ['Mug', 'Cup']];
    }
}
