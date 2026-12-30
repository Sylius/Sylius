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

namespace Sylius\Promotion\Event;

class CatalogPromotionUpdated
{
    public function __construct(public string $code)
    {
    }
}

if (!class_exists(\Sylius\Component\Promotion\Event\CatalogPromotionUpdated::class, false)) {
    class_alias(CatalogPromotionUpdated::class, \Sylius\Component\Promotion\Event\CatalogPromotionUpdated::class);
}
