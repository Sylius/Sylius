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

use Sylius\Component\User\Model\UserInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'sylius:user:promote',
    description: 'Promotes a user by adding roles.',
)]
class PromoteUserCommand extends AbstractRoleCommand
{
    protected function configure(): void
    {
        $this
            ->setDefinition([
                new InputArgument('email', InputArgument::REQUIRED, 'Email'),
                new InputArgument('roles', InputArgument::IS_ARRAY, 'Security roles'),
                new InputOption('super-admin', null, InputOption::VALUE_NONE, 'Set the user as a super admin'),
                new InputOption('user-type', null, InputOption::VALUE_REQUIRED, 'User type'),
            ])
            ->setHelp(
                <<<EOT
The <info>sylius:user:promote</info> command promotes a user by adding security roles

  <info>php app/console sylius:user:promote matthieu@email.com</info>
EOT
            )
        ;
    }

    protected function executeRoleCommand(InputInterface $input, OutputInterface $output, UserInterface $user, array $securityRoles): void
    {
        $outputStyle = new SymfonyStyle($input, $output);
        $error = false;
        $successMessages = [];

        foreach ($securityRoles as $securityRole) {
            if ($user->hasRole($securityRole)) {
                $outputStyle->warning(sprintf('User "%s" already has "%s" security role.', $user->getEmail(), $securityRole));
                $error = true;

                continue;
            }

            $user->addRole($securityRole);
            $successMessages[] = sprintf('Security role "%s" has been added to user "%s".', $securityRole, $user->getEmail());
        }

        if (!$error) {
            if ([] !== $successMessages) {
                $outputStyle->success($successMessages);
            }
            $this->getEntityManager($input->getOption('user-type'))->flush();
        } else {
            $outputStyle->error(sprintf('No roles added to user "%s".', $user->getEmail()));
        }
    }
}
