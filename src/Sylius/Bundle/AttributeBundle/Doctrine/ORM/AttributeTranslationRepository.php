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

namespace Sylius\Bundle\AttributeBundle\Doctrine\ORM;

class_exists(\Sylius\Attribute\Doctrine\ORM\AttributeTranslationRepository::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Attribute\Doctrine\ORM\AttributeTranslationRepository" instead. */
    class AttributeTranslationRepository extends \Sylius\Attribute\Doctrine\ORM\AttributeTranslationRepository
    {
    }
}
