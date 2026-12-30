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

namespace Sylius\Core\Doctrine\ORM\EventListener;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Doctrine\ORM\UnitOfWork;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\ShopUserInterface;

/**
 * Keeps user's username synchronized with email.
 */
final class DefaultUsernameORMListener
{
    public function onFlush(OnFlushEventArgs $onFlushEventArgs): void
    {
        $entityManager = $onFlushEventArgs->getObjectManager();
        $unitOfWork = $entityManager->getUnitOfWork();

        $this->processEntities($unitOfWork->getScheduledEntityInsertions(), $entityManager, $unitOfWork);
        $this->processEntities($unitOfWork->getScheduledEntityUpdates(), $entityManager, $unitOfWork);
    }

    /** @param array<mixed> $entities */
    private function processEntities(array $entities, EntityManagerInterface $entityManager, UnitOfWork $unitOfWork): void
    {
        foreach ($entities as $entity) {
            if (!$entity instanceof ShopUserInterface && !$entity instanceof CustomerInterface) {
                continue;
            }

            if ($entity instanceof ShopUserInterface) {
                $user = $entity;
                $customer = $user->getCustomer();
            } else {
                $customer = $entity;
                $user = $customer->getUser();
            }

            if (!$customer || !$user) {
                continue;
            }

            if ($customer->getEmail() === $user->getUsername() && $customer->getEmailCanonical() === $user->getUsernameCanonical()) {
                continue;
            }

            $user->setUsername($customer->getEmail());
            $user->setUsernameCanonical($customer->getEmailCanonical());

            $userMetadata = $entityManager->getClassMetadata($user::class);
            $unitOfWork->recomputeSingleEntityChangeSet($userMetadata, $user);
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\DefaultUsernameORMListener::class, false)) {
    class_alias(DefaultUsernameORMListener::class, \Sylius\Bundle\CoreBundle\EventListener\DefaultUsernameORMListener::class);
}
