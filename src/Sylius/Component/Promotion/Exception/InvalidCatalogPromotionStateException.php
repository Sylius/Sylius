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

namespace Sylius\Component\Promotion\Exception;

class_exists(\Sylius\Promotion\Exception\InvalidCatalogPromotionStateException::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Promotion\Exception\InvalidCatalogPromotionStateException" instead. */
    final class InvalidCatalogPromotionStateException extends \Sylius\Promotion\Exception\InvalidCatalogPromotionStateException
    {
    }
}
