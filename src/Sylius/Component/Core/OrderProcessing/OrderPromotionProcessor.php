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

namespace Sylius\Component\Core\OrderProcessing;

class_exists(\Sylius\Core\OrderProcessing\OrderPromotionProcessor::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\OrderProcessing\OrderPromotionProcessor" instead. */
    final class OrderPromotionProcessor extends \Sylius\Core\OrderProcessing\OrderPromotionProcessor
    {
    }
}
