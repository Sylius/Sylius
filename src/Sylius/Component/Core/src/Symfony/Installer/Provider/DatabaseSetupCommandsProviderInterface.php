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

namespace Sylius\Core\Symfony\Installer\Provider;

use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

interface DatabaseSetupCommandsProviderInterface
{
    /** @return array<string, array<mixed>> */
    public function getCommands(InputInterface $input, OutputInterface $output, QuestionHelper $questionHelper): array;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Installer\Provider\DatabaseSetupCommandsProviderInterface::class, false)) {
    class_alias(DatabaseSetupCommandsProviderInterface::class, \Sylius\Bundle\CoreBundle\Installer\Provider\DatabaseSetupCommandsProviderInterface::class);
}
