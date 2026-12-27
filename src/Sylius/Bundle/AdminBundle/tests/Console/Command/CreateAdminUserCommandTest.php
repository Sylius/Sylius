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

namespace Tests\Sylius\Bundle\AdminBundle\Console\Command;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\AdminBundle\Command\CreateAdminUser;
use Sylius\Bundle\AdminBundle\Console\Command\CreateAdminUserCommand;
use Sylius\Bundle\AdminBundle\Console\Command\Factory\QuestionFactoryInterface;
use Sylius\Bundle\AdminBundle\Exception\CreateAdminUserFailedException;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

#[AllowMockObjectsWithoutExpectations]
final class CreateAdminUserCommandTest extends TestCase
{
    private const string EMAIL = 'sylius@example.com';

    private const string LOCALE_CODE = 'en_US';

    private const string USERNAME = 'Username';

    private const string PASSWORD = 'Password';

    private const string FIRST_NAME = 'First name';

    private const string LAST_NAME = 'Last name';

    private const string YES = 'yes';

    private const string NO = 'no';

    private CommandTester $command;

    private MockObject $messageBus;

    private QuestionFactoryInterface $questionFactory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->messageBus = $this->createMock(MessageBusInterface::class);
        $this->questionFactory = $this->createMock(QuestionFactoryInterface::class);

        $this->command = new CommandTester(
            new CreateAdminUserCommand($this->messageBus, self::LOCALE_CODE, $this->questionFactory),
        );
    }

    #[Test]
    public function it_creates_an_admin_user_if_accepted_in_the_summary(): void
    {
        $this
            ->questionFactory
            ->expects($this->once())
            ->method('createEmail')
            ->willReturn($this->createQuestionMock('Email'));

        $this
            ->questionFactory
            ->expects($this->exactly(2))
            ->method('createWithNotNullValidator')
            ->willReturnOnConsecutiveCalls(
                $this->createQuestionMock('Username'),
                $this->createQuestionMock('New password'),
            );

        $this->command->setInputs($this->getDefaultCommandInputsSetup());

        $message = new CreateAdminUser(...array_values($this->getDefaultAdminUserDataSetup()));

        $this->messageBus->expects($this->once())
            ->method('dispatch')
            ->with($message)
            ->willReturn(new Envelope($message, [new HandledStamp(self::anything(), 'handler')]))
        ;

        $this->command->execute([]);

        $this->command->assertCommandIsSuccessful();
        self::assertStringContainsString('Admin user has been successfully created.', $this->command->getDisplay());
    }

    #[Test]
    public function it_creates_an_admin_user_with_both_access_levels(): void
    {
        $this
            ->questionFactory
            ->expects($this->once())
            ->method('createEmail')
            ->willReturn($this->createQuestionMock('Email'));

        $this
            ->questionFactory
            ->expects($this->exactly(2))
            ->method('createWithNotNullValidator')
            ->willReturnOnConsecutiveCalls(
                $this->createQuestionMock('Username'),
                $this->createQuestionMock('New password'),
            );

        $inputs = $this->getDefaultCommandInputsSetup();
        $inputs['access_levels'] = '0,1';

        $this->command->setInputs($inputs);

        $adminUserData = $this->getDefaultAdminUserDataSetup();
        $adminUserData['administration_access'] = true;
        $adminUserData['api_access'] = true;

        $message = new CreateAdminUser(...array_values($adminUserData));

        $this->messageBus->expects($this->once())
            ->method('dispatch')
            ->with($message)
            ->willReturn(new Envelope($message, [new HandledStamp(self::anything(), 'handler')]))
        ;

        $this->command->execute([]);

        $this->command->assertCommandIsSuccessful();
        self::assertStringContainsString('Administration access, API access', $this->command->getDisplay());
    }

    #[Test]
    public function it_does_not_create_an_admin_user_if_declined_in_the_summary(): void
    {
        $this->command->setInputs([
            'email' => self::EMAIL,
            'username' => self::USERNAME,
            'firstname' => 'Sylius',
            'lastname' => 'Admin',
            'password' => 'sylius',
            'localeCode' => self::LOCALE_CODE,
            'admin_user_enabled' => self::YES,
            'access_levels' => '',
            'creation_confirmation' => self::NO,
        ]);

        $this
            ->questionFactory
            ->expects($this->once())
            ->method('createEmail')
            ->willReturn($this->createQuestionMock('Email'));

        $this
            ->questionFactory
            ->expects($this->exactly(2))
            ->method('createWithNotNullValidator')
            ->willReturnOnConsecutiveCalls(
                $this->createQuestionMock('Username'),
                $this->createQuestionMock('New password'),
            );

        $this->messageBus->expects($this->never())->method('dispatch');

        self::assertSame(Command::INVALID, $this->command->execute([]));
        self::assertStringContainsString('Admin user creation has been aborted.', $this->command->getDisplay());
    }

    #[Test]
    public function it_does_not_create_an_admin_user_if_dispatched_command_returns_failure(): void
    {
        $adminUserData = $this->getDefaultAdminUserDataSetup();

        $this->command->setInputs($this->getDefaultCommandInputsSetup());

        $message = new CreateAdminUser(...array_values($adminUserData));

        $this
            ->questionFactory
            ->expects($this->once())
            ->method('createEmail')
            ->willReturn($this->createQuestionMock('Email'));

        $this
            ->questionFactory
            ->expects($this->exactly(2))
            ->method('createWithNotNullValidator')
            ->willReturnOnConsecutiveCalls(
                $this->createQuestionMock('Username'),
                $this->createQuestionMock('New password'),
            );

        $this->messageBus->expects($this->once())
            ->method('dispatch')
            ->with($message)
            ->willThrowException(new HandlerFailedException(
                new Envelope($message),
                [new CreateAdminUserFailedException('Some validation error')],
            ))
        ;

        $this->command->execute([]);

        self::assertSame(Command::FAILURE, $this->command->getStatusCode());
    }

    #[Test]
    public function it_does_not_create_an_admin_user_if_command_is_not_interactive(): void
    {
        self::assertSame(Command::FAILURE, $this->command->execute([], ['interactive' => false]));
    }

    private function getDefaultCommandInputsSetup(): array
    {
        return [
            'email' => self::EMAIL,
            'username' => self::USERNAME,
            'first_name' => self::FIRST_NAME,
            'last_name' => self::LAST_NAME,
            'password' => self::PASSWORD,
            'locale_code' => self::LOCALE_CODE,
            'admin_user_enabled' => self::YES,
            'access_levels' => '',
            'creation_confirmation' => self::YES,
        ];
    }

    private function getDefaultAdminUserDataSetup(): array
    {
        return [
            'email' => self::EMAIL,
            'username' => self::USERNAME,
            'first_name' => self::FIRST_NAME,
            'last_name' => self::LAST_NAME,
            'password' => self::PASSWORD,
            'locale_code' => self::LOCALE_CODE,
            'admin_user_enabled' => true,
            'administration_access' => true,
            'api_access' => false,
        ];
    }

    private function createQuestionMock(string $askedQuestion): MockObject
    {
        $question = $this->createMock(Question::class);
        $question
            ->method('isTrimmable')
            ->willReturn(true);
        $question
            ->method('getQuestion')
            ->willReturn($askedQuestion);

        return $question;
    }
}
