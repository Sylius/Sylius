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

namespace Tests\Sylius\Locale\Symfony\Stub;

use Sylius\Locale\Attribute\AsLocaleContext;
use Sylius\Locale\Context\LocaleContextInterface;

#[AsLocaleContext(priority: 15)]
final class LocaleContextStub implements LocaleContextInterface
{
    public function getLocaleCode(): string
    {
        return '';
    }
}
