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

use Sylius\Attribute\Model\AttributeTranslationInterface;
use Sylius\Attribute\Repository\AttributeTranslationRepositoryInterface;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;

/**
 * @implements AttributeTranslationRepositoryInterface<AttributeTranslationInterface>
 */
class AttributeTranslationRepository extends EntityRepository implements AttributeTranslationRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\AttributeBundle\Doctrine\ORM\AttributeTranslationRepository::class, false)) {
    class_alias(AttributeTranslationRepository::class, \Sylius\Bundle\AttributeBundle\Doctrine\ORM\AttributeTranslationRepository::class);
}
