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

class_exists(\Sylius\Core\Doctrine\ORM\AttributeRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Doctrine\ORM\AttributeRepository" instead.
     *
     * @template T of \Sylius\Component\Attribute\Model\AttributeInterface
     *
     * @extends \Sylius\Core\Doctrine\ORM\AttributeRepository<T>
     */
    class AttributeRepository extends \Sylius\Core\Doctrine\ORM\AttributeRepository
    {
    }
}
