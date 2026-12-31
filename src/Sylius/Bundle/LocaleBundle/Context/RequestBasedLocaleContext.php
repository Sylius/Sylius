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

namespace Sylius\Bundle\LocaleBundle\Context;

class_exists(\Sylius\Locale\Symfony\Context\RequestBasedLocaleContext::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Locale\Symfony\Context\RequestBasedLocaleContext" instead. */
    final class RequestBasedLocaleContext extends \Sylius\Locale\Symfony\Context\RequestBasedLocaleContext
    {
    }
}
