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

namespace Sylius\Bundle\CoreBundle\DependencyInjection\Compiler\BackwardsCompatibility;

class_exists(\Sylius\Core\Symfony\DependencyInjection\Compiler\BackwardsCompatibility\ResolveShopUserTargetEntityPass::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Symfony\DependencyInjection\Compiler\BackwardsCompatibility\ResolveShopUserTargetEntityPass" instead. */
    final class ResolveShopUserTargetEntityPass extends \Sylius\Core\Symfony\DependencyInjection\Compiler\BackwardsCompatibility\ResolveShopUserTargetEntityPass
    {
    }
}
