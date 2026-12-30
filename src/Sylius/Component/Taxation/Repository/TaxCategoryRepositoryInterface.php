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

namespace Sylius\Component\Taxation\Repository;

interface_exists(\Sylius\Taxation\Repository\TaxCategoryRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Taxation\Repository\TaxCategoryRepositoryInterface" instead.
     *
     * @template T of \Sylius\Taxation\Model\TaxCategoryInterface
     *
     * @extends \Sylius\Taxation\Repository\TaxCategoryRepositoryInterface<T>
     */
    interface TaxCategoryRepositoryInterface extends \Sylius\Taxation\Repository\TaxCategoryRepositoryInterface
    {
    }
}
