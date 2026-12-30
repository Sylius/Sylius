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

namespace Sylius\Bundle\InventoryBundle\Validator\Constraints;

class_exists(\Sylius\Inventory\Symfony\Validator\Constraints\InStockValidator::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Inventory\Symfony\Validator\Constraints\InStockValidator" instead. */
    final class InStockValidator extends \Sylius\Inventory\Symfony\Validator\Constraints\InStockValidator
    {
    }
}
