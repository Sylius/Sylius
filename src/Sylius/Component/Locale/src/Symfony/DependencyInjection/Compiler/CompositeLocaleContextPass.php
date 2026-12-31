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

namespace Sylius\Locale\Symfony\DependencyInjection\Compiler;

use Sylius\Bundle\ResourceBundle\DependencyInjection\Compiler\PrioritizedCompositeServicePass;

final class CompositeLocaleContextPass extends PrioritizedCompositeServicePass
{
    public function __construct()
    {
        parent::__construct(
            'sylius.context.locale',
            'sylius.context.locale.composite',
            'sylius.context.locale',
            'addContext',
        );
    }
}

if (!class_exists(\Sylius\Bundle\LocaleBundle\DependencyInjection\Compiler\CompositeLocaleContextPass::class, false)) {
    class_alias(CompositeLocaleContextPass::class, \Sylius\Bundle\LocaleBundle\DependencyInjection\Compiler\CompositeLocaleContextPass::class);
}
