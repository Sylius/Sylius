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

namespace Sylius\Bundle\AttributeBundle\DependencyInjection\Compiler;

class_exists(\Sylius\Attribute\Symfony\DependencyInjection\Compiler\RegisterAttributeFactoryPass::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Attribute\Symfony\DependencyInjection\Compiler\RegisterAttributeFactoryPass" instead. */
    final class RegisterAttributeFactoryPass extends \Sylius\Attribute\Symfony\DependencyInjection\Compiler\RegisterAttributeFactoryPass
    {
    }
}
