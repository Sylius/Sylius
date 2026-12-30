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

namespace Sylius\Attribute\Doctrine\ORM;

use Sylius\Attribute\Model\AttributeInterface;
use Sylius\Attribute\Repository\AttributeRepositoryInterface;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;

/**
 * @implements AttributeRepositoryInterface<AttributeInterface>
 */
class AttributeRepository extends EntityRepository implements AttributeRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\AttributeBundle\Doctrine\ORM\AttributeRepository::class, false)) {
    class_alias(AttributeRepository::class, \Sylius\Bundle\AttributeBundle\Doctrine\ORM\AttributeRepository::class);
}
