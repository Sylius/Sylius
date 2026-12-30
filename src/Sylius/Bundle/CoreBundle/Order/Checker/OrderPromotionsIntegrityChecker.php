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

namespace Sylius\Bundle\CoreBundle\Order\Checker;

class_exists(\Sylius\Core\Order\Checker\OrderPromotionsIntegrityChecker::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Order\Checker\OrderPromotionsIntegrityChecker" instead. */
    final class OrderPromotionsIntegrityChecker extends \Sylius\Core\Order\Checker\OrderPromotionsIntegrityChecker
    {
    }
}
