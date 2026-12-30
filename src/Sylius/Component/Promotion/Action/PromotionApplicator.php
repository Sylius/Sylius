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

namespace Sylius\Component\Promotion\Action;

class_exists(\Sylius\Promotion\Action\PromotionApplicator::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Promotion\Action\PromotionApplicator" instead. */
    final class PromotionApplicator extends \Sylius\Promotion\Action\PromotionApplicator
    {
    }
}
