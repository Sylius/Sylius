<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Paweł Jędrzejewski
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\Tests\Api\Security;

use Sylius\Tests\Api\JsonApiTestCase;
use Sylius\Tests\Api\Utils\AdminUserLoginTrait;
use Sylius\Tests\Api\Utils\ShopUserLoginTrait;
use Symfony\Component\HttpFoundation\Response;

/**
 * An administrator and a shop customer may legitimately share an e-mail address, as they live in
 * separate tables. A token must therefore only be accepted by the API section it has been issued for.
 */
final class JwtAudienceTest extends JsonApiTestCase
{
    use AdminUserLoginTrait;
    use ShopUserLoginTrait;

    private const SHARED_EMAIL = 'shared@example.com';

    private const FIXTURES = ['authentication/admin_and_shop_user_sharing_an_email.yaml'];

    /** @test */
    public function it_accepts_an_administrator_token_on_the_admin_api(): void
    {
        $this->loadFixturesFromFiles(self::FIXTURES);

        $this->client->request('GET', '/api/v2/admin/orders', [], [], $this->authorizationHeader($this->logInAdminUser(self::SHARED_EMAIL)));

        $this->assertSame(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
    }

    /** @test */
    public function it_accepts_a_shop_user_token_on_the_shop_api(): void
    {
        $this->loadFixturesFromFiles(self::FIXTURES);

        $this->client->request('GET', '/api/v2/shop/addresses', [], [], $this->authorizationHeader($this->logInShopUser(self::SHARED_EMAIL)));

        $this->assertSame(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
    }

    /** @test */
    public function it_denies_a_shop_user_token_used_on_the_admin_api(): void
    {
        $this->loadFixturesFromFiles(self::FIXTURES);

        $this->client->request('GET', '/api/v2/admin/orders', [], [], $this->authorizationHeader($this->logInShopUser(self::SHARED_EMAIL)));

        $this->assertSame(Response::HTTP_UNAUTHORIZED, $this->client->getResponse()->getStatusCode());
    }

    /** @test */
    public function it_denies_an_administrator_token_used_on_the_shop_api(): void
    {
        $this->loadFixturesFromFiles(self::FIXTURES);

        $this->client->request('GET', '/api/v2/shop/addresses', [], [], $this->authorizationHeader($this->logInAdminUser(self::SHARED_EMAIL)));

        $this->assertSame(Response::HTTP_UNAUTHORIZED, $this->client->getResponse()->getStatusCode());
    }

    private function authorizationHeader(string $token): array
    {
        $authorizationHeader = self::$container->getParameter('sylius.api.authorization_header');

        return array_merge(['HTTP_' . $authorizationHeader => 'Bearer ' . $token], self::CONTENT_TYPE_HEADER);
    }
}
