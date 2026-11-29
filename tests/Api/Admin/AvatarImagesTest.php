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

namespace Sylius\Tests\Api\Admin;

use Sylius\Component\Core\Model\AdminUserInterface;
use Sylius\Tests\Api\JsonApiTestCase;
use Sylius\Tests\Api\Utils\AdminUserLoginTrait;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

final class AvatarImagesTest extends JsonApiTestCase
{
    use AdminUserLoginTrait;

    /** @test */
    public function it_prevents_uploading_an_avatar_image_that_is_not_an_image(): void
    {
        $fixtures = $this->loadFixturesFromFiles(['authentication/api_administrator.yaml']);
        /** @var AdminUserInterface $adminUser */
        $adminUser = $fixtures['admin'];

        $token = $this->logInAdminUser('api@example.com');
        $authorizationHeader = self::$container->getParameter('sylius.api.authorization_header');

        $this->client->request(
            'POST',
            '/api/v2/admin/avatar-images',
            ['owner' => sprintf('/api/v2/admin/administrators/%s', $adminUser->getId())],
            ['file' => new UploadedFile(__DIR__ . '/../../Resources/not_an_image.php.txt', 'shell.php', 'application/x-php')],
            [
                'CONTENT_TYPE' => 'multipart/form-data',
                'HTTP_ACCEPT' => 'application/ld+json',
                'HTTP_' . $authorizationHeader => 'Bearer ' . $token,
            ],
        );

        $this->assertResponseCode($this->client->getResponse(), Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
