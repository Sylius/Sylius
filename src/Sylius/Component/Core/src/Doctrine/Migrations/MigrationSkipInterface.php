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

namespace Sylius\Core\Doctrine\Migrations;

interface MigrationSkipInterface
{
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Doctrine\Migrations\MigrationSkipInterface::class, false)) {
    class_alias(MigrationSkipInterface::class, \Sylius\Bundle\CoreBundle\Doctrine\Migrations\MigrationSkipInterface::class);
}
