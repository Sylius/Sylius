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

use ApiTestCase\JsonApiTestCase;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class PaymentRequestInvalidHashTest extends JsonApiTestCase
{
    #[Before]
    public function setUpClient(): void
    {
        $this->client = self::createClient(['debug' => false], ['HTTP_ACCEPT' => 'text/html']);
    }

    #[DataProvider('getUrlsWithInvalidHash')]
    #[Test]
    public function it_returns_not_found_for_payment_request_url_with_invalid_hash(string $url): void
    {
        $this->loadFixturesFromFiles(['resources/channels.yml']);

        $this->client->request('GET', $url);

        $this->assertResponseStatusCodeSame(404);
    }

    #[Test]
    public function it_returns_not_found_for_admin_payment_request_page_with_invalid_hash(): void
    {
        $this->loadFixturesFromFiles(['authentication/administrator.yml', 'resources/channels.yml']);

        $this->client->followRedirects();
        $this->client->request('GET', '/admin/login');
        $this->client->submitForm('Login', [
            '_username' => 'sylius',
            '_password' => 'sylius',
        ]);

        $this->client->request('GET', '/admin/payments/1/payment-requests/not-a-uuid');

        $this->assertResponseStatusCodeSame(404);
    }

    /** @return iterable<string, array{string}> */
    public static function getUrlsWithInvalidHash(): iterable
    {
        yield 'shop pay' => ['/en_US/payment-request/pay/not-a-uuid'];
        yield 'shop after pay' => ['/en_US/order/after-pay/not-a-uuid'];
        yield 'notify' => ['/payment-requests/not-a-uuid'];
    }
}
