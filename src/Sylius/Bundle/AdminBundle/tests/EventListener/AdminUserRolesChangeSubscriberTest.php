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

namespace Tests\Sylius\Bundle\AdminBundle\EventListener;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\AdminBundle\EventListener\AdminUserRolesChangeSubscriber;
use Sylius\Bundle\AdminBundle\SectionResolver\AdminSection;
use Sylius\Bundle\CoreBundle\SectionResolver\SectionInterface;
use Sylius\Bundle\CoreBundle\SectionResolver\SectionProviderInterface;
use Sylius\Component\Core\Model\AdminUser;
use Sylius\Component\Core\Model\AdminUserInterface;
use Sylius\Component\Core\Model\ShopUser;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\User\UserInterface;

#[AllowMockObjectsWithoutExpectations]
final class AdminUserRolesChangeSubscriberTest extends TestCase
{
    private MockObject&Security $security;

    private MockObject&SectionProviderInterface $sectionProvider;

    private AdminUserRolesChangeSubscriber $subscriber;

    protected function setUp(): void
    {
        $this->security = $this->createMock(Security::class);
        $this->sectionProvider = $this->createMock(SectionProviderInterface::class);
        $this->sectionProvider->method('getSection')->willReturn(new AdminSection());

        $this->subscriber = new AdminUserRolesChangeSubscriber($this->security, $this->sectionProvider);
    }

    public function testSubscribesToKernelRequestEventAfterTheFirewall(): void
    {
        $this->assertSame(
            [KernelEvents::REQUEST => ['logOutAdministratorWithChangedRoles', 7]],
            AdminUserRolesChangeSubscriber::getSubscribedEvents(),
        );
    }

    public function testLogsOutAdministratorWhoseRolesHaveBeenRevoked(): void
    {
        $this->security->method('getToken')->willReturn($this->createToken(
            $this->createAdminUser(administrationAccess: false),
            [AdminUserInterface::DEFAULT_ADMIN_ROLE],
        ));
        $response = new RedirectResponse('/admin/login');
        $this->security->expects($this->once())->method('logout')->with(false)->willReturn($response);

        $event = $this->createEvent();
        $this->subscriber->logOutAdministratorWithChangedRoles($event);

        $this->assertSame($response, $event->getResponse());
    }

    public function testLogsOutAdministratorWhoHasBeenGrantedAnotherRole(): void
    {
        $this->security->method('getToken')->willReturn($this->createToken(
            $this->createAdminUser(apiAccess: true),
            [AdminUserInterface::DEFAULT_ADMIN_ROLE],
        ));
        $this->security->expects($this->once())->method('logout')->with(false);

        $this->subscriber->logOutAdministratorWithChangedRoles($this->createEvent());
    }

    public function testKeepsAdministratorWithUnchangedRolesLoggedInRegardlessOfTheirOrder(): void
    {
        $this->security->method('getToken')->willReturn($this->createToken(
            $this->createAdminUser(apiAccess: true),
            [AdminUserInterface::API_ACCESS_ROLE, AdminUserInterface::DEFAULT_ADMIN_ROLE],
        ));
        $this->security->expects($this->never())->method('logout');

        $event = $this->createEvent();
        $this->subscriber->logOutAdministratorWithChangedRoles($event);

        $this->assertNull($event->getResponse());
    }

    public function testDoesNothingWithoutToken(): void
    {
        $this->security->method('getToken')->willReturn(null);
        $this->security->expects($this->never())->method('logout');

        $this->subscriber->logOutAdministratorWithChangedRoles($this->createEvent());
    }

    public function testDoesNothingForNonAdminUser(): void
    {
        $this->security->method('getToken')->willReturn($this->createToken(new ShopUser(), ['ROLE_ADMINISTRATION_ACCESS']));
        $this->security->expects($this->never())->method('logout');

        $this->subscriber->logOutAdministratorWithChangedRoles($this->createEvent());
    }

    public function testDoesNothingOutsideAdminSection(): void
    {
        $sectionProvider = $this->createMock(SectionProviderInterface::class);
        $sectionProvider->method('getSection')->willReturn($this->createMock(SectionInterface::class));
        $this->security->expects($this->never())->method('getToken');
        $this->security->expects($this->never())->method('logout');

        (new AdminUserRolesChangeSubscriber($this->security, $sectionProvider))
            ->logOutAdministratorWithChangedRoles($this->createEvent())
        ;
    }

    public function testDoesNothingForSubRequest(): void
    {
        $this->security->expects($this->never())->method('getToken');
        $this->security->expects($this->never())->method('logout');

        $this->subscriber->logOutAdministratorWithChangedRoles($this->createEvent(HttpKernelInterface::SUB_REQUEST));
    }

    private function createAdminUser(bool $administrationAccess = true, bool $apiAccess = false): AdminUserInterface
    {
        $adminUser = new AdminUser();
        $adminUser->setAdministrationAccess($administrationAccess);
        $adminUser->setApiAccess($apiAccess);

        return $adminUser;
    }

    /** @param string[] $roles */
    private function createToken(UserInterface $user, array $roles): UsernamePasswordToken
    {
        return new UsernamePasswordToken($user, 'admin', $roles);
    }

    private function createEvent(int $requestType = HttpKernelInterface::MAIN_REQUEST): RequestEvent
    {
        return new RequestEvent($this->createMock(HttpKernelInterface::class), new Request(), $requestType);
    }
}
