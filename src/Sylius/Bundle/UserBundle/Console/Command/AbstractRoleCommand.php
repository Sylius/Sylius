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

namespace Sylius\Bundle\UserBundle\Console\Command;

class_exists(\Sylius\User\Symfony\Console\Command\AbstractRoleCommand::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\User\Symfony\Console\Command\AbstractRoleCommand" instead. */
    abstract class AbstractRoleCommand extends \Sylius\User\Symfony\Console\Command\AbstractRoleCommand
    {
    }
}
