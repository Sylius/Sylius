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

use Sylius\Component\Promotion\Model\CatalogPromotionScopeInterface as BaseCatalogPromotionScopeInterface;

interface CatalogPromotionScopeInterface extends BaseCatalogPromotionScopeInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Model\CatalogPromotionScopeInterface::class, false)) {
    class_alias(CatalogPromotionScopeInterface::class, \Sylius\Component\Core\Model\CatalogPromotionScopeInterface::class);
}
