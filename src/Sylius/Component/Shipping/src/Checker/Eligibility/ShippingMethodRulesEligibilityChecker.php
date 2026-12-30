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

namespace Sylius\Shipping\Checker\Eligibility;

use Sylius\Component\Registry\ServiceRegistryInterface;
use Sylius\Shipping\Checker\Rule\RuleCheckerInterface;
use Sylius\Shipping\Model\ShippingMethodInterface;
use Sylius\Shipping\Model\ShippingMethodRuleInterface;
use Sylius\Shipping\Model\ShippingSubjectInterface;

final class ShippingMethodRulesEligibilityChecker implements ShippingMethodEligibilityCheckerInterface
{
    public function __construct(private ServiceRegistryInterface $ruleRegistry)
    {
    }

    public function isEligible(ShippingSubjectInterface $shippingSubject, ShippingMethodInterface $shippingMethod): bool
    {
        if (!$shippingMethod->hasRules()) {
            return true;
        }

        foreach ($shippingMethod->getRules() as $rule) {
            if (!$this->isEligibleToRule($shippingSubject, $rule)) {
                return false;
            }
        }

        return true;
    }

    private function isEligibleToRule(ShippingSubjectInterface $subject, ShippingMethodRuleInterface $rule): bool
    {
        /** @var RuleCheckerInterface $checker */
        $checker = $this->ruleRegistry->get($rule->getType());

        return $checker->isEligible($subject, $rule->getConfiguration());
    }
}

if (!class_exists(\Sylius\Component\Shipping\Checker\Eligibility\ShippingMethodRulesEligibilityChecker::class, false)) {
    class_alias(ShippingMethodRulesEligibilityChecker::class, \Sylius\Component\Shipping\Checker\Eligibility\ShippingMethodRulesEligibilityChecker::class);
}
