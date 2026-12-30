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

namespace Sylius\Core\Calculator;

use Sylius\Core\Exception\MissingChannelConfigurationException;
use Sylius\Core\Model\ProductVariantInterface;

interface ProductVariantPricesCalculatorInterface
{
    /**
     * @param array<string, mixed> $context
     *
     * @throws MissingChannelConfigurationException when price for given channel does not exist
     */
    public function calculate(ProductVariantInterface $productVariant, array $context): int;

    /**
     * @param array<string, mixed> $context
     *
     * @throws MissingChannelConfigurationException when price for given channel does not exist
     */
    public function calculateOriginal(ProductVariantInterface $productVariant, array $context): int;

    /** @param array<string, mixed> $context */
    public function calculateLowestPriceBeforeDiscount(ProductVariantInterface $productVariant, array $context): ?int;
}

if (!interface_exists(\Sylius\Component\Core\Calculator\ProductVariantPricesCalculatorInterface::class, false)) {
    class_alias(ProductVariantPricesCalculatorInterface::class, \Sylius\Component\Core\Calculator\ProductVariantPricesCalculatorInterface::class);
}
