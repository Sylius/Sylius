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

namespace Sylius\Bundle\PromotionBundle\Console\Command;

class_exists(\Sylius\Promotion\Symfony\Console\Command\GenerateCouponsCommand::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Promotion\Symfony\Console\Command\GenerateCouponsCommand" instead. */
    final class GenerateCouponsCommand extends \Sylius\Promotion\Symfony\Console\Command\GenerateCouponsCommand
    {
    }
}
