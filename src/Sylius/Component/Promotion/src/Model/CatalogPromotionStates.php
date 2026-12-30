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

namespace Sylius\Promotion\Model;

final class CatalogPromotionStates
{
    public const STATE_INACTIVE = 'inactive';

    public const STATE_PROCESSING = 'processing';

    public const STATE_ACTIVE = 'active';

    private function __construct()
    {
    }
}

if (!class_exists(\Sylius\Component\Promotion\Model\CatalogPromotionStates::class, false)) {
    class_alias(CatalogPromotionStates::class, \Sylius\Component\Promotion\Model\CatalogPromotionStates::class);
}
