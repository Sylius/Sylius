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

namespace Sylius\Core\Model;

use Sylius\Component\Promotion\Model\CatalogPromotionScope as BaseCatalogPromotionScope;

class CatalogPromotionScope extends BaseCatalogPromotionScope implements CatalogPromotionScopeInterface
{
}

if (!class_exists(\Sylius\Component\Core\Model\CatalogPromotionScope::class, false)) {
    class_alias(CatalogPromotionScope::class, \Sylius\Component\Core\Model\CatalogPromotionScope::class);
}
