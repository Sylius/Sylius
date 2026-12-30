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

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Core\Model\AvatarImageInterface;
use Sylius\Core\Model\ImageInterface;
use Sylius\Core\Repository\AvatarImageRepositoryInterface;

/**
 * @template T of AvatarImageInterface
 *
 * @implements AvatarImageRepositoryInterface<T>
 */
final class AvatarImageRepository extends EntityRepository implements AvatarImageRepositoryInterface
{
    public function findOneByOwnerId(string $id): ?ImageInterface
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.owner = :ownerId')
            ->setParameter('ownerId', $id)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Doctrine\ORM\AvatarImageRepository::class, false)) {
    class_alias(AvatarImageRepository::class, \Sylius\Bundle\CoreBundle\Doctrine\ORM\AvatarImageRepository::class);
}
