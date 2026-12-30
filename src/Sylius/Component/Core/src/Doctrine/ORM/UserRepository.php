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

namespace Sylius\Core\Doctrine\ORM;

use Sylius\Bundle\UserBundle\Doctrine\ORM\UserRepository as BaseUserRepository;
use Sylius\Component\User\Model\UserInterface;
use Sylius\Component\User\Repository\UserRepositoryInterface;

/**
 * @template T of UserInterface
 *
 * @extends BaseUserRepository<T>
 *
 * @implements UserRepositoryInterface<T>
 */
class UserRepository extends BaseUserRepository implements UserRepositoryInterface
{
    public function findOneByEmail(string $email): ?UserInterface
    {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.customer', 'customer')
            ->andWhere('customer.emailCanonical = :email')
            ->setParameter('email', $email)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Doctrine\ORM\UserRepository::class, false)) {
    class_alias(UserRepository::class, \Sylius\Bundle\CoreBundle\Doctrine\ORM\UserRepository::class);
}
