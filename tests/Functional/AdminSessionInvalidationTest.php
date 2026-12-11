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
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Sylius\Component\Core\Model\AdminUserInterface;

final class AdminSessionInvalidationTest extends JsonApiTestCase
{
    #[Before]
    public function setUpClient(): void
    {
        $this->client = self::createClient(['debug' => false], ['HTTP_ACCEPT' => 'text/html']);
    }

    /** @param callable(AdminUserInterface): void $modify */
    #[DataProvider('provideChangesRequiringReauthentication')]
    #[Test]
    public function it_logs_out_an_administrator_after_a_change_requiring_reauthentication(callable $modify): void
    {
        $this->loginAdminUser();

        $this->modifyAdminUser($modify);

        $this->client->request('GET', '/admin/');

        $this->assertResponseRedirects('/admin/login');
    }

    #[Test]
    public function it_keeps_an_administrator_logged_in_when_unrelated_data_has_been_changed(): void
    {
        $this->loginAdminUser();

        $this->modifyAdminUser(static fn (AdminUserInterface $adminUser) => $adminUser->setFirstName('Changed'));

        $this->assertAdminUserIsLoggedIn();
    }

    #[Test]
    public function it_keeps_an_administrator_logged_in_after_changing_their_own_password(): void
    {
        $this->loginAdminUser();

        $crawler = $this->client->request('GET', sprintf('/admin/users/%s/edit', $this->findAdminUser()->getId()));
        $form = $crawler->filter('form[name="sylius_admin_admin_user"]')->form();
        $form['sylius_admin_admin_user[plainPassword]'] = 'new-password';
        $this->client->submit($form);

        $this->assertResponseRedirects();

        $this->assertAdminUserIsLoggedIn();
    }

    #[Test]
    public function it_keeps_an_administrator_logged_in_after_failing_to_revoke_their_own_administration_access(): void
    {
        $this->loginAdminUser();

        $crawler = $this->client->request('GET', sprintf('/admin/users/%s/edit', $this->findAdminUser()->getId()));
        $form = $crawler->filter('form[name="sylius_admin_admin_user"]')->form();
        $form['sylius_admin_admin_user[administrationAccess]']->untick();
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(422);

        $this->assertAdminUserIsLoggedIn();
    }

    /** @return iterable<string, array{callable(AdminUserInterface): void}> */
    public static function provideChangesRequiringReauthentication(): iterable
    {
        yield 'account disabled' => [static fn (AdminUserInterface $adminUser) => $adminUser->setEnabled(false)];
        yield 'administration access revoked' => [static fn (AdminUserInterface $adminUser) => $adminUser->setAdministrationAccess(false)];
        yield 'api access granted' => [static fn (AdminUserInterface $adminUser) => $adminUser->setApiAccess(true)];
        yield 'password changed' => [static fn (AdminUserInterface $adminUser) => $adminUser->setPassword('changed-password-hash')];
        yield 'username changed' => [static fn (AdminUserInterface $adminUser) => $adminUser->setUsername('changed')];
    }

    private function loginAdminUser(): void
    {
        $this->loadFixturesFromFiles([
            'authentication/administrator.yml',
            'resources/channels.yml',
        ]);

        $this->client->request('GET', '/admin/login');
        $this->client->submitForm('Login', [
            '_username' => 'sylius',
            '_password' => 'sylius',
        ]);

        $this->assertAdminUserIsLoggedIn();
    }

    /** @param callable(AdminUserInterface): void $modify */
    private function modifyAdminUser(callable $modify): void
    {
        $modify($this->findAdminUser());

        /** @var EntityManagerInterface $entityManager */
        $entityManager = self::getContainer()->get('doctrine.orm.entity_manager');
        $entityManager->flush();
        $entityManager->clear();
    }

    private function findAdminUser(): AdminUserInterface
    {
        return self::getContainer()->get('sylius.repository.admin_user')->findOneBy(['username' => 'sylius']);
    }

    private function assertAdminUserIsLoggedIn(): void
    {
        $this->client->request('GET', '/admin/');

        $this->assertResponseStatusCodeSame(200);
    }
}
