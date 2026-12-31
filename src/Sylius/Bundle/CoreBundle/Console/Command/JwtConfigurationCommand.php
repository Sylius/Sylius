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

namespace Sylius\Bundle\CoreBundle\Console\Command;

use Sylius\Bundle\CoreBundle\Installer\Executor\CommandExecutor;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'sylius:install:jwt-setup',
    description: 'Setup JWT token.',
)]
final class JwtConfigurationCommand extends Command
{
    protected function configure(): void
    {
        $this
            ->setHelp(
                <<<EOT
The <info>%command.name%</info> command generates JWT token.
EOT
            )
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $outputStyle = new SymfonyStyle($input, $output);
        $outputStyle->text('Generating JWT token for Sylius API');

        if (!$outputStyle->confirm('Do you want to generate JWT token?', false)) {
            return Command::SUCCESS;
        }

        $commandExecutor = new CommandExecutor($input, $output, $this->getApplication());
        $commandExecutor->runCommand('lexik:jwt:generate-keypair', ['--overwrite' => true], $output);

        $outputStyle->note([
            'Please, remember to enable Sylius API',
            'https://docs.sylius.com/en/1.10/book/api/introduction.html',
        ]);

        return Command::SUCCESS;
    }
}
