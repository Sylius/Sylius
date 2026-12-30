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

namespace Sylius\Core\Repository;

use Sylius\Core\Model\ImageInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ImageInterface
 *
 * @extends RepositoryInterface<T>
 */
interface AvatarImageRepositoryInterface extends RepositoryInterface
{
    public function findOneByOwnerId(string $id): ?ImageInterface;
}

if (!interface_exists(\Sylius\Component\Core\Repository\AvatarImageRepositoryInterface::class, false)) {
    class_alias(AvatarImageRepositoryInterface::class, \Sylius\Component\Core\Repository\AvatarImageRepositoryInterface::class);
}
