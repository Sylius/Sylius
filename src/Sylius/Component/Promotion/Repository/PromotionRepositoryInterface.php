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

namespace Sylius\Component\Promotion\Repository;

interface_exists(\Sylius\Promotion\Repository\PromotionRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Promotion\Repository\PromotionRepositoryInterface" instead.
     *
     * @template T of \Sylius\Promotion\Model\PromotionInterface
     *
     * @extends \Sylius\Promotion\Repository\PromotionRepositoryInterface<T>
     */
    interface PromotionRepositoryInterface extends \Sylius\Promotion\Repository\PromotionRepositoryInterface
    {
    }
}
