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

namespace Sylius\Core\Symfony\Security\Checker;

use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\User\Model\UserInterface;
use Sylius\Core\Model\ChannelInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface as SymfonyUserInterface;

final readonly class VerificationAwareEnabledUserChecker implements UserCheckerInterface
{
    public function __construct(
        private UserCheckerInterface $userChecker,
        private ChannelContextInterface $channelContext,
    ) {
    }

    public function checkPreAuth(SymfonyUserInterface $user): void
    {
        if ($this->isPendingVerification($user)) {
            return;
        }

        $this->userChecker->checkPreAuth($user);
    }

    public function checkPostAuth(SymfonyUserInterface $user, ?TokenInterface $token = null): void
    {
        $this->userChecker->checkPostAuth($user);
    }

    private function isPendingVerification(SymfonyUserInterface $user): bool
    {
        if (!$user instanceof UserInterface) {
            return false;
        }

        $channel = $this->channelContext->getChannel();

        return $channel instanceof ChannelInterface &&
            $channel->isAccountVerificationRequired() &&
            null === $user->getVerifiedAt();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Security\Checker\VerificationAwareEnabledUserChecker::class, false)) {
    class_alias(VerificationAwareEnabledUserChecker::class, \Sylius\Bundle\CoreBundle\Security\Checker\VerificationAwareEnabledUserChecker::class);
}
