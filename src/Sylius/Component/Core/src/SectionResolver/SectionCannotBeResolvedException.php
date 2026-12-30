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

namespace Sylius\Core\SectionResolver;

final class SectionCannotBeResolvedException extends \RuntimeException
{
}

if (!class_exists(\Sylius\Bundle\CoreBundle\SectionResolver\SectionCannotBeResolvedException::class, false)) {
    class_alias(SectionCannotBeResolvedException::class, \Sylius\Bundle\CoreBundle\SectionResolver\SectionCannotBeResolvedException::class);
}
