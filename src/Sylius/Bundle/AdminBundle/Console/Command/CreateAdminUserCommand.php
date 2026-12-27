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

namespace Sylius\Bundle\AdminBundle\Console\Command;

use Sylius\Bundle\AdminBundle\Command\CreateAdminUser;
use Sylius\Bundle\AdminBundle\Console\Command\Factory\QuestionFactoryInterface;
use Sylius\Bundle\AdminBundle\Exception\CreateAdminUserFailedException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Intl\Locales;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(
    name: 'sylius:admin-user:create',
    description: 'Create a new admin user',
)]
final class CreateAdminUserCommand extends Command
{
    use HandleTrait;

    private const string ADMINISTRATION_ACCESS = 'Administration access';

    private const string API_ACCESS = 'API access';

    protected SymfonyStyle $io;

    public function __construct(
        MessageBusInterface $messageBus,
        private string $defaultLocaleCode,
        private QuestionFactoryInterface $questionFactory,
    ) {
        $this->messageBus = $messageBus;

        parent::__construct();
    }

    protected function initialize(InputInterface $input, OutputInterface $output): void
    {
        $this->io = new SymfonyStyle($input, $output);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if (!$input->isInteractive()) {
            $this->io->error('This command must be run interactively.');

            return Command::FAILURE;
        }

        $this->io->title('Admin user creation');

        $adminUserData = $this->askAdminUserData();

        $this->showSummary($adminUserData);

        if (!$this->adminCreationConfirmed()) {
            $this->io->error('Admin user creation has been aborted.');

            return Command::INVALID;
        }

        try {
            $this->handle(new CreateAdminUser(...array_values($adminUserData)));
        } catch (HandlerFailedException $exception) {
            $exceptions = $exception->getWrappedExceptions(CreateAdminUserFailedException::class);
            if ($wrappedException = reset($exceptions)) {
                $this->io->error($wrappedException->getMessage());
            }

            return Command::FAILURE;
        }

        $this->io->success('Admin user has been successfully created.');

        return Command::SUCCESS;
    }

    /** @return array<array-key, mixed> */
    private function askAdminUserData(): array
    {
        $adminUserData = [];

        $adminUserData['email'] = $this->io->askQuestion($this->questionFactory->createEmail());
        $adminUserData['username'] = $this->io->askQuestion(
            $this->questionFactory->createWithNotNullValidator('Username'),
        );
        $adminUserData['first_name'] = $this->io->ask('First name');
        $adminUserData['last_name'] = $this->io->ask('Last name');
        $adminUserData['plain_password'] = $this->io->askQuestion(
            $this->questionFactory->createWithNotNullValidator('Password', true),
        );

        $localeCodes = Locales::getNames();
        $adminUserData['locale_code'] = $this->io->choice('Locale code', $localeCodes, $this->defaultLocaleCode);

        $adminUserData['enabled'] = $this->io->confirm('Do you want to enable this admin user?', true);

        $accessLevels = $this->askAccessLevels();
        $adminUserData['administration_access'] = in_array(self::ADMINISTRATION_ACCESS, $accessLevels, true);
        $adminUserData['api_access'] = in_array(self::API_ACCESS, $accessLevels, true);

        return $adminUserData;
    }

    /** @return array<array-key, string> */
    private function askAccessLevels(): array
    {
        $question = new ChoiceQuestion(
            'Access levels (comma-separated, at least one)',
            [self::ADMINISTRATION_ACCESS, self::API_ACCESS],
            '0',
        );
        $question->setMultiselect(true);

        return $this->io->askQuestion($question);
    }

    /** @param array<array-key, mixed> $adminUserData */
    private function showSummary(array $adminUserData): void
    {
        $accessLevels = array_filter([
            $adminUserData['administration_access'] ? self::ADMINISTRATION_ACCESS : null,
            $adminUserData['api_access'] ? self::API_ACCESS : null,
        ]);

        $this->io->writeln('The following admin user will be created:');
        $this->io->table(
            [
                'Email', 'Username', 'First name', 'Last name', 'Locale code', 'Enabled', 'Access levels',
            ],
            [
                [
                    $adminUserData['email'],
                    $adminUserData['username'],
                    $adminUserData['first_name'],
                    $adminUserData['last_name'],
                    $adminUserData['locale_code'],
                    $adminUserData['enabled'] ? 'Yes' : 'No',
                    implode(', ', $accessLevels),
                ],
            ],
        );
    }

    private function adminCreationConfirmed(): bool
    {
        return $this->io->confirm('Do you want to save this admin user?');
    }
}
