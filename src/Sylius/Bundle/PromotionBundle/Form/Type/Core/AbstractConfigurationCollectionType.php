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

namespace Sylius\Bundle\PromotionBundle\Form\Type\Core;

class_exists(\Sylius\Promotion\Symfony\Form\Type\Core\AbstractConfigurationCollectionType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Promotion\Symfony\Form\Type\Core\AbstractConfigurationCollectionType" instead. */
    abstract class AbstractConfigurationCollectionType extends \Sylius\Promotion\Symfony\Form\Type\Core\AbstractConfigurationCollectionType
    {
    }
}
