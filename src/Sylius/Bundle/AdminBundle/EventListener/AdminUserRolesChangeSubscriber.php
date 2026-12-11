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

namespace Sylius\Bundle\AdminBundle\EventListener;

use Sylius\Bundle\AdminBundle\SectionResolver\AdminSection;
use Sylius\Bundle\CoreBundle\SectionResolver\SectionProviderInterface;
use Sylius\Component\Core\Model\AdminUserInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final readonly class AdminUserRolesChangeSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private Security $security,
        private SectionProviderInterface $sectionProvider,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['logOutAdministratorWithChangedRoles', 7],
        ];
    }

    public function logOutAdministratorWithChangedRoles(RequestEvent $event): void
    {
        if (!$event->isMainRequest() || !$this->sectionProvider->getSection() instanceof AdminSection) {
            return;
        }

        $token = $this->security->getToken();
        $user = $token?->getUser();
        if (!$user instanceof AdminUserInterface) {
            return;
        }

        $tokenRoles = $token->getRoleNames();
        $userRoles = $user->getRoles();
        sort($tokenRoles);
        sort($userRoles);

        if ($tokenRoles === $userRoles) {
            return;
        }

        $response = $this->security->logout(false);
        if (null !== $response) {
            $event->setResponse($response);
        }
    }
}
