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

namespace Sylius\Core\Symfony\Installer\Setup;

use Sylius\Component\Addressing\Model\CountryInterface;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

interface CountrySetupInterface
{
    public function setup(InputInterface $input, OutputInterface $output, QuestionHelper $questionHelper): CountryInterface;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Installer\Setup\CountrySetupInterface::class, false)) {
    class_alias(CountrySetupInterface::class, \Sylius\Bundle\CoreBundle\Installer\Setup\CountrySetupInterface::class);
}
