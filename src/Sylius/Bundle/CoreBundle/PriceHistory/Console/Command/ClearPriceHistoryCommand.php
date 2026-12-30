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

namespace Sylius\Bundle\CoreBundle\PriceHistory\Console\Command;

class_exists(\Sylius\Core\Symfony\PriceHistory\Console\Command\ClearPriceHistoryCommand::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Symfony\PriceHistory\Console\Command\ClearPriceHistoryCommand" instead. */
    final class ClearPriceHistoryCommand extends \Sylius\Core\Symfony\PriceHistory\Console\Command\ClearPriceHistoryCommand
    {
    }
}
