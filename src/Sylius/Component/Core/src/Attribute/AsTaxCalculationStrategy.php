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

namespace Sylius\Core\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsTaxCalculationStrategy
{
    public const SERVICE_TAG = 'sylius.taxation.calculation_strategy';

    public function __construct(
        private string $type,
        private string $label,
        private int $priority = 0,
    ) {
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Attribute\AsTaxCalculationStrategy::class, false)) {
    class_alias(AsTaxCalculationStrategy::class, \Sylius\Bundle\CoreBundle\Attribute\AsTaxCalculationStrategy::class);
}
