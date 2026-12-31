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

use PHPUnit\Framework\Attributes\Test;
use Sylius\Tests\Api\JsonApiTestCase;
use Sylius\Tests\Api\Utils\OrderPlacerTrait;
use Symfony\Component\HttpFoundation\Response;

final class AdjustmentsTest extends JsonApiTestCase
{
    use OrderPlacerTrait;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpOrderPlacer();
    }

    #[Test]
    public function it_returns_not_found_on_get_adjustment(): void
    {
        $this->loadFixturesFromFiles([
            'channel/channel.yaml',
            'cart.yaml',
            'country.yaml',
            'shipping_method.yaml',
            'payment_method.yaml',
        ]);

        $order = $this->placeOrder('token');

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/adjustments/' . $order->getAdjustments()->first()->getId(),
            server: $this->headerBuilder()->withJsonLdAccept()->build(),
        );

        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function it_returns_not_found_on_getting_adjustments_of_a_non_existing_order(): void
    {
        $this->loadFixturesFromFiles(['channel/channel.yaml']);

        $this->client->request(
            method: 'GET',
            uri: '/api/v2/shop/orders/non-existing/adjustments',
            server: $this->headerBuilder()->withJsonLdAccept()->build(),
        );

        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }
}
