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

namespace Sylius\Taxation\Model;

interface TaxableInterface
{
    public function getTaxCategory(): ?TaxCategoryInterface;
}

if (!interface_exists(\Sylius\Component\Taxation\Model\TaxableInterface::class, false)) {
    class_alias(TaxableInterface::class, \Sylius\Component\Taxation\Model\TaxableInterface::class);
}
