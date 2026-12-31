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

use Doctrine\ORM\EntityManagerInterface;
use Sylius\Bundle\CoreBundle\Installer\Checker\CommandDirectoryChecker;
use Sylius\Bundle\CoreBundle\Installer\Setup\ChannelDefaultTaxZoneSetupInterface;
use Sylius\Bundle\CoreBundle\Installer\Setup\ChannelSetupInterface;
use Sylius\Bundle\CoreBundle\Installer\Setup\CountrySetupInterface;
use Sylius\Bundle\CoreBundle\Installer\Setup\CurrencySetupInterface;
use Sylius\Bundle\CoreBundle\Installer\Setup\LocaleSetupInterface;
use Sylius\Bundle\CoreBundle\Installer\Setup\ZoneSetupInterface;
use Sylius\Component\Core\Model\AdminUserInterface;
use Sylius\Component\User\Repository\UserRepositoryInterface;
use Sylius\Resource\Factory\FactoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\SymfonyQuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Webmozart\Assert\Assert;

#[AsCommand(
    name: 'sylius:install:setup',
    description: 'Sylius configuration setup.',
)]
final class SetupCommand extends AbstractInstallCommand
{
    /**
     * @param FactoryInterface<AdminUserInterface> $adminUserFactory
     * @param UserRepositoryInterface<AdminUserInterface> $adminUserRepository
     */
    public function __construct(
        protected readonly EntityManagerInterface $entityManager,
        protected readonly CommandDirectoryChecker $commandDirectoryChecker,
        protected readonly CurrencySetupInterface $currencySetup,
        protected readonly LocaleSetupInterface $localeSetup,
        protected readonly ChannelSetupInterface $channelSetup,
        protected readonly FactoryInterface $adminUserFactory,
        protected readonly UserRepositoryInterface $adminUserRepository,
        protected readonly ValidatorInterface $validator,
        protected readonly ?CountrySetupInterface $countrySetup = null,
        protected readonly ?ZoneSetupInterface $zoneSetup = null,
        protected readonly ?ChannelDefaultTaxZoneSetupInterface $channelDefaultTaxZoneSetup = null,
    ) {
        parent::__construct($this->entityManager, $this->commandDirectoryChecker);

        if (null === $this->countrySetup) {
            trigger_deprecation(
                'sylius/core',
                '2.3',
                'Not passing $countrySetup to "%s" constructor is deprecated and will be prohibited in Sylius 3.0.',
                self::class,
            );
        }

        if (null === $this->zoneSetup) {
            trigger_deprecation(
                'sylius/core',
                '2.3',
                'Not passing $zoneSetup to "%s" constructor is deprecated and will be prohibited in Sylius 3.0.',
                self::class,
            );
        }

        if (null === $this->channelDefaultTaxZoneSetup) {
            trigger_deprecation(
                'sylius/core',
                '2.3',
                'Not passing $channelDefaultTaxZoneSetup to "%s" constructor is deprecated and will be prohibited in Sylius 3.0.',
                self::class,
            );
        }
    }

    protected function configure(): void
    {
        $this
            ->setHelp(
                <<<EOT
The <info>%command.name%</info> command allows user to configure basic Sylius data.
EOT
            )
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $questionHelper = new SymfonyQuestionHelper();

        $currency = $this->currencySetup->setup($input, $output, $questionHelper);
        $locale = $this->localeSetup->setup($input, $output, $questionHelper);

        $country = null !== $this->countrySetup ? $this->countrySetup->setup($input, $output, $questionHelper) : null;
        $zone = null !== $this->zoneSetup && null !== $country ? $this->zoneSetup->setup($country) : null;

        $this->channelSetup->setup($locale, $currency, $country);

        if (null !== $zone && null !== $this->channelDefaultTaxZoneSetup) {
            $this->channelDefaultTaxZoneSetup->setup($zone, $input, $output, $questionHelper);
        }

        $this->setupAdministratorUser($input, $output, $locale->getCode());

        return Command::SUCCESS;
    }

    protected function setupAdministratorUser(InputInterface $input, OutputInterface $output, string $localeCode): void
    {
        $outputStyle = new SymfonyStyle($input, $output);
        $outputStyle->section('Create your administrator account');

        try {
            $user = $this->configureNewUser($this->adminUserFactory->createNew(), $input, $outputStyle);
        } catch (\InvalidArgumentException) {
            return;
        }

        $user->setEnabled(true);
        $user->setLocaleCode($localeCode);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $outputStyle->success('Administrator account successfully registered.');
    }

    private function configureNewUser(
        AdminUserInterface $user,
        InputInterface $input,
        SymfonyStyle $outputStyle,
    ): AdminUserInterface {
        if ($input->getOption('no-interaction')) {
            Assert::null($this->adminUserRepository->findOneByEmail('sylius@example.com'));

            $user->setEmail('sylius@example.com');
            $user->setUsername('sylius');
            $user->setPlainPassword('sylius');

            return $user;
        }

        $email = $this->getAdministratorEmail($outputStyle);
        $user->setEmail($email);
        $user->setUsername($this->getAdministratorUsername($outputStyle, $email));

        $outputStyle->info('First name and last name are optional, press enter to leave them blank. The password is hidden while typing.');

        $user->setFirstName($this->getAdministratorFirstName($outputStyle));
        $user->setLastName($this->getAdministratorLastName($outputStyle));
        $user->setPlainPassword($this->getAdministratorPassword($outputStyle));

        return $user;
    }

    private function createEmailQuestion(): Question
    {
        return (new Question('E-mail'))
            ->setValidator(
                /**
                 * @param mixed $value
                 */
                function ($value): string {
                    $errors = $this->validator->validate((string) $value, [new Email(), new NotBlank()]);
                    foreach ($errors as $error) {
                        throw new \DomainException((string) $error->getMessage());
                    }

                    return $value;
                },
            )
            ->setMaxAttempts(3)
        ;
    }

    private function getAdministratorEmail(SymfonyStyle $outputStyle): string
    {
        do {
            $email = $outputStyle->askQuestion($this->createEmailQuestion());
            $exists = null !== $this->adminUserRepository->findOneByEmail($email);

            if ($exists) {
                $outputStyle->error('E-Mail is already in use!');
            }
        } while ($exists);

        return $email;
    }

    private function getAdministratorUsername(SymfonyStyle $outputStyle, string $email): string
    {
        do {
            $username = $outputStyle->askQuestion(new Question('Username', $email));
            $exists = null !== $this->adminUserRepository->findOneBy(['username' => $username]);

            if ($exists) {
                $outputStyle->error('Username is already in use!');
            }
        } while ($exists);

        return $username;
    }

    private function getAdministratorFirstName(SymfonyStyle $outputStyle): string
    {
        return (string) $outputStyle->askQuestion(new Question('First name'));
    }

    private function getAdministratorLastName(SymfonyStyle $outputStyle): string
    {
        return (string) $outputStyle->askQuestion(new Question('Last name'));
    }

    private function getAdministratorPassword(SymfonyStyle $outputStyle): string
    {
        $validator = $this->getPasswordQuestionValidator();

        do {
            $passwordQuestion = $this->createPasswordQuestion('Choose password', $validator);
            $confirmPasswordQuestion = $this->createPasswordQuestion('Confirm password', $validator);

            $password = $outputStyle->askQuestion($passwordQuestion);
            $repeatedPassword = $outputStyle->askQuestion($confirmPasswordQuestion);

            if ($repeatedPassword !== $password) {
                $outputStyle->error('Passwords do not match!');
            }
        } while ($repeatedPassword !== $password);

        return $password;
    }

    private function getPasswordQuestionValidator(): \Closure
    {
        return
            /** @param mixed $value */
            function ($value): string {
                $errors = $this->validator->validate($value, [new NotBlank()]);
                foreach ($errors as $error) {
                    throw new \DomainException((string) $error->getMessage());
                }

                return $value;
            }
        ;
    }

    private function createPasswordQuestion(string $message, \Closure $validator): Question
    {
        return (new Question($message))
            ->setValidator($validator)
            ->setMaxAttempts(3)
            ->setHidden(true)
            ->setHiddenFallback(false)
        ;
    }
}
