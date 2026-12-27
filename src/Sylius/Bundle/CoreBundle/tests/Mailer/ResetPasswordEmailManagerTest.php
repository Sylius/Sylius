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

namespace Tests\Sylius\Bundle\CoreBundle\Mailer;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use Sylius\Bundle\CoreBundle\Mailer\ResetPasswordEmailManagerInterface;
use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Core\Model\AdminUser;
use Sylius\Component\Core\Model\ChannelInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AllowMockObjectsWithoutExpectations]
final class ResetPasswordEmailManagerTest extends KernelTestCase
{
    private const string RECIPIENT_EMAIL = 'sylius@example.com';

    private ResetPasswordEmailManagerInterface $resetPasswordEmailManager;

    private TranslatorInterface $translator;

    private AdminUser $adminUser;

    protected function setUp(): void
    {
        $container = self::getContainer();

        /** @var ChannelInterface&MockObject $channel */
        $channel = $this->createMock(ChannelInterface::class);
        $channel->method('getHostname')->willReturn(null);
        /** @var ChannelContextInterface&MockObject $channelContext */
        $channelContext = $this->createMock(ChannelContextInterface::class);
        $channelContext->method('getChannel')->willReturn($channel);

        $container->set('sylius.context.channel', $channelContext);

        $this->resetPasswordEmailManager = $container->get(ResetPasswordEmailManagerInterface::class);

        $this->translator = $container->get('translator');

        $this->adminUser = new AdminUser();
        $this->adminUser->setEmail(self::RECIPIENT_EMAIL);
    }

    #[Test]
    public function it_sends_admin_reset_password_email(): void
    {
        $this->resetPasswordEmailManager->sendAdminResetPasswordEmail($this->adminUser, 'en_US');

        self::assertEmailCount(1);
        $email = self::getMailerMessage();
        self::assertEmailAddressContains($email, 'To', self::RECIPIENT_EMAIL);
        self::assertEmailHtmlBodyContains(
            $email,
            $this->translator->trans(
                id: 'sylius.email.admin_password_reset.to_reset_your_password_token',
                locale: 'en_US',
            ),
        );
    }
}
