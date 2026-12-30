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

namespace Sylius\Bundle\PromotionBundle\Provider;

interface_exists(\Sylius\Promotion\Provider\EligibleCatalogPromotionsProviderInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Promotion\Provider\EligibleCatalogPromotionsProviderInterface" instead.
     *
     * @template T of \Sylius\Promotion\Model\CatalogPromotionInterface
     *
     * @extends \Sylius\Promotion\Provider\EligibleCatalogPromotionsProviderInterface<T>
     */
    interface EligibleCatalogPromotionsProviderInterface extends \Sylius\Promotion\Provider\EligibleCatalogPromotionsProviderInterface
    {
    }
}
