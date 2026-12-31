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

namespace Tests\Sylius\Bundle\UserBundle\Console\Command;

use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\UserBundle\Console\Command\DemoteUserCommand;
use Sylius\Component\User\Model\User;
use Sylius\Component\User\Repository\UserRepositoryInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\HelperSet;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Tester\CommandTester;

final class DemoteUserCommandTest extends TestCase
{
    private const ROLES_QUESTION = 'Please enter user\'s roles';

    private CommandTester $commandTester;

    private MockObject&ObjectManager $objectManager;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = new User();
        $this->user->setEmail('admin@example.com');
        $this->user->addRole('ROLE_TEST');
        $this->user->addRole('ROLE_ADMINISTRATION_ACCESS');

        $userRepository = $this->createMock(UserRepositoryInterface::class);
        $userRepository->method('findOneByEmail')->willReturn($this->user);

        $this->objectManager = $this->createMock(ObjectManager::class);
        $this->objectManager->method('getRepository')->willReturn($userRepository);

        $managerRegistry = $this->createMock(ManagerRegistry::class);
        $managerRegistry->method('getManagerForClass')->willReturn($this->objectManager);

        $command = new DemoteUserCommand(
            $managerRegistry,
            ['admin' => ['user' => ['classes' => ['model' => User::class]]]],
        );

        $command->setHelperSet(new HelperSet([new QuestionHelper()]));

        $this->commandTester = new CommandTester($command);
    }

    #[Test]
    public function it_removes_roles_given_as_argument(): void
    {
        $this->objectManager->expects($this->once())->method('flush');

        $this->commandTester->execute([
            'email' => 'admin@example.com',
            'roles' => ['ROLE_TEST'],
            '--user-type' => 'admin',
        ]);

        $this->commandTester->assertCommandIsSuccessful();
        $this->assertFalse($this->user->hasRole('ROLE_TEST'));
    }

    #[Test]
    public function it_asks_for_roles_when_none_are_given(): void
    {
        $this->objectManager->expects($this->once())->method('flush');

        $this->commandTester->setInputs(['ROLE_TEST']);

        $this->commandTester->execute([
            'email' => 'admin@example.com',
            '--user-type' => 'admin',
        ]);

        $this->commandTester->assertCommandIsSuccessful();
        $this->assertStringContainsString(self::ROLES_QUESTION, $this->commandTester->getDisplay());
        $this->assertFalse($this->user->hasRole('ROLE_TEST'));
    }

    #[Test]
    public function it_asks_for_roles_again_when_the_answer_is_blank(): void
    {
        $this->objectManager->expects($this->once())->method('flush');

        $this->commandTester->setInputs(['', 'ROLE_TEST']);

        $this->commandTester->execute([
            'email' => 'admin@example.com',
            '--user-type' => 'admin',
        ]);

        $this->commandTester->assertCommandIsSuccessful();
        $this->assertStringContainsString('The value cannot be blank.', $this->commandTester->getDisplay());
        $this->assertFalse($this->user->hasRole('ROLE_TEST'));
    }

    #[Test]
    public function it_ignores_repeated_whitespace_between_given_roles(): void
    {
        $this->objectManager->expects($this->once())->method('flush');

        $this->commandTester->setInputs(['ROLE_TEST    ROLE_ADMINISTRATION_ACCESS']);

        $this->commandTester->execute([
            'email' => 'admin@example.com',
            '--user-type' => 'admin',
        ]);

        $this->commandTester->assertCommandIsSuccessful();
        $this->assertFalse($this->user->hasRole('ROLE_TEST'));
        $this->assertFalse($this->user->hasRole('ROLE_ADMINISTRATION_ACCESS'));
    }

    #[Test]
    public function it_removes_administration_access_without_asking_for_roles_when_super_admin_option_is_given(): void
    {
        $this->commandTester->execute([
            'email' => 'admin@example.com',
            '--super-admin' => true,
            '--user-type' => 'admin',
        ]);

        $this->commandTester->assertCommandIsSuccessful();
        $this->assertStringNotContainsString(self::ROLES_QUESTION, $this->commandTester->getDisplay());
        $this->assertFalse($this->user->hasRole('ROLE_ADMINISTRATION_ACCESS'));
        $this->assertTrue($this->user->hasRole('ROLE_TEST'));
    }

    #[Test]
    public function it_fails_when_no_roles_are_given_in_non_interactive_mode(): void
    {
        $this->objectManager->expects($this->never())->method('flush');

        $this->commandTester->execute(
            [
                'email' => 'admin@example.com',
                '--user-type' => 'admin',
            ],
            ['interactive' => false],
        );

        $this->assertSame(Command::FAILURE, $this->commandTester->getStatusCode());
        $this->assertStringContainsString('No roles given', $this->commandTester->getDisplay());
        $this->assertTrue($this->user->hasRole('ROLE_TEST'));
        $this->assertTrue($this->user->hasRole('ROLE_ADMINISTRATION_ACCESS'));
    }
}
