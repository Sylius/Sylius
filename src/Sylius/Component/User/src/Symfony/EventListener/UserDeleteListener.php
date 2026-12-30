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

namespace Sylius\User\Symfony\EventListener;

use Sylius\Resource\Model\ResourceInterface;
use Sylius\Resource\Symfony\EventDispatcher\GenericEvent;
use Sylius\User\Model\UserInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Webmozart\Assert\Assert;

final readonly class UserDeleteListener
{
    public function __construct(private TokenStorageInterface $tokenStorage, private RequestStack $requestStack)
    {
    }

    /** @throws \InvalidArgumentException */
    public function deleteUser(GenericEvent $event): void
    {
        $user = $event->getSubject();
        Assert::isInstanceOf($user, UserInterface::class);

        if ($this->isTryingToDeleteLoggedInUser($user)) {
            $event->stopPropagation();
            $event->setErrorCode(Response::HTTP_UNPROCESSABLE_ENTITY);
            $event->setMessage('Cannot remove currently logged in user.');

            $session = $this->requestStack->getSession();
            /** @var FlashBagInterface $flashBag */
            $flashBag = $session->getBag('flashes');
            $flashBag->add('error', 'Cannot remove currently logged in user.');
        }
    }

    private function isTryingToDeleteLoggedInUser(UserInterface $user): bool
    {
        $token = $this->tokenStorage->getToken();
        if (!$token) {
            return false;
        }

        $loggedUser = $token->getUser();
        if ($loggedUser === null) {
            return false;
        }

        Assert::isInstanceOf($loggedUser, ResourceInterface::class);

        return $loggedUser->getId() === $user->getId() && $loggedUser->getRoles() === $user->getRoles();
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\EventListener\UserDeleteListener::class, false)) {
    class_alias(UserDeleteListener::class, \Sylius\Bundle\UserBundle\EventListener\UserDeleteListener::class);
}
