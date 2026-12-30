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

namespace Sylius\Core\Promotion\Checker\Rule;

use Sylius\Component\Promotion\Checker\Rule\RuleCheckerInterface;
use Sylius\Component\Promotion\Exception\UnsupportedTypeException;
use Sylius\Component\Promotion\Model\PromotionSubjectInterface;
use Sylius\Core\Model\OrderInterface;

final class PerChannelRuleChecker implements RuleCheckerInterface
{
    public function __construct(private RuleCheckerInterface $ruleChecker)
    {
    }

    /**
     * @param array<string, mixed> $configuration
     *
     * @throws UnsupportedTypeException
     */
    public function isEligible(PromotionSubjectInterface $subject, array $configuration): bool
    {
        if (!$subject instanceof OrderInterface) {
            throw new UnsupportedTypeException($subject, OrderInterface::class);
        }

        $channel = $subject->getChannel();
        if (null === $channel) {
            return false;
        }

        $channelCode = $channel->getCode();
        if (!isset($configuration[$channelCode]) || !is_array($configuration[$channelCode])) {
            return false;
        }

        return $this->ruleChecker->isEligible($subject, $configuration[$channelCode]);
    }
}

if (!class_exists(\Sylius\Component\Core\Promotion\Checker\Rule\PerChannelRuleChecker::class, false)) {
    class_alias(PerChannelRuleChecker::class, \Sylius\Component\Core\Promotion\Checker\Rule\PerChannelRuleChecker::class);
}
