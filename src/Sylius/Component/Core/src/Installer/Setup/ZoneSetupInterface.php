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

namespace Sylius\Core\Installer\Setup;

use Sylius\Component\Addressing\Model\CountryInterface;
use Sylius\Component\Addressing\Model\ZoneInterface;

interface ZoneSetupInterface
{
    public function setup(CountryInterface $country): ZoneInterface;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Installer\Setup\ZoneSetupInterface::class, false)) {
    class_alias(ZoneSetupInterface::class, \Sylius\Bundle\CoreBundle\Installer\Setup\ZoneSetupInterface::class);
}
