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

namespace Sylius\Bundle\AttributeBundle;

class_exists(\Sylius\Attribute\Symfony\SyliusAttributeBundle::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Attribute\Symfony\SyliusAttributeBundle" instead. */
    final class SyliusAttributeBundle extends \Sylius\Attribute\Symfony\SyliusAttributeBundle
    {
    }
}
