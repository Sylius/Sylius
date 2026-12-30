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

namespace Sylius\Component\Core\Factory;

interface_exists(\Sylius\Core\Factory\PromotionActionFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Factory\PromotionActionFactoryInterface" instead.
     *
     * @template T of \Sylius\Component\Promotion\Model\PromotionActionInterface
     *
     * @extends \Sylius\Core\Factory\PromotionActionFactoryInterface<T>
     */
    interface PromotionActionFactoryInterface extends \Sylius\Core\Factory\PromotionActionFactoryInterface
    {
    }
}
