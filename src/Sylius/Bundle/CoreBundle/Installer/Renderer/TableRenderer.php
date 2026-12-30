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

namespace Sylius\Bundle\CoreBundle\Installer\Renderer;

class_exists(\Sylius\Core\Symfony\Installer\Renderer\TableRenderer::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Symfony\Installer\Renderer\TableRenderer" instead. */
    final class TableRenderer extends \Sylius\Core\Symfony\Installer\Renderer\TableRenderer
    {
    }
}
