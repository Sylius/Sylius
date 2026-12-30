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

namespace Sylius\Promotion\Checker\Comparison;

final class ComparisonOperatorMatcher implements ComparisonOperatorMatcherInterface
{
    public function getAvailableComparisonOperators(): array
    {
        return [
            'greater_than_equal' => '>=',
            'equal' => '===',
            'different' => '!==',
            'lower_than' => '<',
            'lower_than_equal' => '<=',
            'greater_than' => '>',
        ];
    }

    public function getDefaultComparisonOperator(): string
    {
        return self::DEFAULT_COMPARISON_OPERATOR;
    }

    public function match(int $subjectValue, int $configuredValue, string $comparisonOperator): bool
    {
        return match ($comparisonOperator) {
            '>=' => $subjectValue >= $configuredValue,
            '===' => $subjectValue === $configuredValue,
            '!==' => $subjectValue !== $configuredValue,
            '<' => $subjectValue < $configuredValue,
            '<=' => $subjectValue <= $configuredValue,
            '>' => $subjectValue > $configuredValue,
            default => false,
        };
    }
}

if (!class_exists(\Sylius\Component\Promotion\Checker\Comparison\ComparisonOperatorMatcher::class, false)) {
    class_alias(ComparisonOperatorMatcher::class, \Sylius\Component\Promotion\Checker\Comparison\ComparisonOperatorMatcher::class);
}
