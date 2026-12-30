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

namespace Sylius\Core\Taxation\Exception;

final class UnsupportedTaxCalculationStrategyException extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('Unsupported tax calculation strategy!');
    }
}

if (!class_exists(\Sylius\Component\Core\Taxation\Exception\UnsupportedTaxCalculationStrategyException::class, false)) {
    class_alias(UnsupportedTaxCalculationStrategyException::class, \Sylius\Component\Core\Taxation\Exception\UnsupportedTaxCalculationStrategyException::class);
}
