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

namespace Sylius\Payment\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsPaymentMethodsResolver
{
    public const SERVICE_TAG = 'sylius.payment_method_resolver';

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

if (!class_exists(\Sylius\Bundle\PaymentBundle\Attribute\AsPaymentMethodsResolver::class, false)) {
    class_alias(AsPaymentMethodsResolver::class, \Sylius\Bundle\PaymentBundle\Attribute\AsPaymentMethodsResolver::class);
}
