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

namespace Sylius\Core\Promotion\Action;

use Sylius\Component\Promotion\Action\PromotionActionCommandInterface;
use Sylius\Component\Promotion\Model\PromotionInterface;
use Sylius\Component\Promotion\Model\PromotionSubjectInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Resource\Exception\UnexpectedTypeException;

final class PerChannelPromotionActionCommand implements PromotionActionCommandInterface
{
    public function __construct(private PromotionActionCommandInterface $promotionActionCommand)
    {
    }

    /** @param array<string, mixed> $configuration */
    public function execute(PromotionSubjectInterface $subject, array $configuration, PromotionInterface $promotion): bool
    {
        if (!$subject instanceof OrderInterface) {
            throw new UnexpectedTypeException($subject, OrderInterface::class);
        }

        $channel = $subject->getChannel();
        if (null === $channel) {
            return false;
        }

        $channelCode = $channel->getCode();
        if (!isset($configuration[$channelCode]) || !is_array($configuration[$channelCode])) {
            return false;
        }

        return $this->promotionActionCommand->execute($subject, $configuration[$channelCode], $promotion);
    }

    /** @param array<string, mixed> $configuration */
    public function revert(PromotionSubjectInterface $subject, array $configuration, PromotionInterface $promotion): void
    {
        if (!$subject instanceof OrderInterface) {
            throw new UnexpectedTypeException($subject, OrderInterface::class);
        }

        $channel = $subject->getChannel();
        if (null === $channel) {
            return;
        }

        $channelCode = $channel->getCode();
        if (!isset($configuration[$channelCode]) || !is_array($configuration[$channelCode])) {
            return;
        }

        $this->promotionActionCommand->revert($subject, $configuration[$channelCode], $promotion);
    }
}

if (!class_exists(\Sylius\Component\Core\Promotion\Action\PerChannelPromotionActionCommand::class, false)) {
    class_alias(PerChannelPromotionActionCommand::class, \Sylius\Component\Core\Promotion\Action\PerChannelPromotionActionCommand::class);
}
