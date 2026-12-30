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

namespace Sylius\Product\Exception;

final class ProductWithoutOptionsValuesException extends \Exception
{
    public function __construct(?\Exception $previousException = null)
    {
        parent::__construct('sylius.product_variant.cannot_generate_variants', 0, $previousException);
    }
}

if (!class_exists(\Sylius\Component\Product\Exception\ProductWithoutOptionsValuesException::class, false)) {
    class_alias(ProductWithoutOptionsValuesException::class, \Sylius\Component\Product\Exception\ProductWithoutOptionsValuesException::class);
}
