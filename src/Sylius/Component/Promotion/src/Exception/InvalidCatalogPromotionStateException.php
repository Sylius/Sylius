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

namespace Sylius\Promotion\Exception;

final class InvalidCatalogPromotionStateException extends \RuntimeException
{
}

if (!class_exists(\Sylius\Component\Promotion\Exception\InvalidCatalogPromotionStateException::class, false)) {
    class_alias(InvalidCatalogPromotionStateException::class, \Sylius\Component\Promotion\Exception\InvalidCatalogPromotionStateException::class);
}
