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

namespace Sylius\Bundle\CoreBundle\Doctrine\ORM;

class_exists(\Sylius\Core\Doctrine\ORM\AvatarImageRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Doctrine\ORM\AvatarImageRepository" instead.
     *
     * @template T of \Sylius\Core\Model\AvatarImageInterface
     *
     * @extends \Sylius\Core\Doctrine\ORM\AvatarImageRepository<T>
     */
    final class AvatarImageRepository extends \Sylius\Core\Doctrine\ORM\AvatarImageRepository
    {
    }
}
