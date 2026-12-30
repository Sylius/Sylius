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

namespace Sylius\Bundle\ProductBundle\EventListener;

class_exists(\Sylius\Product\Doctrine\ORM\EventListener\SelectProductAttributeChoiceRemoveListener::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Product\Doctrine\ORM\EventListener\SelectProductAttributeChoiceRemoveListener" instead. */
    final class SelectProductAttributeChoiceRemoveListener extends \Sylius\Product\Doctrine\ORM\EventListener\SelectProductAttributeChoiceRemoveListener
    {
    }
}
