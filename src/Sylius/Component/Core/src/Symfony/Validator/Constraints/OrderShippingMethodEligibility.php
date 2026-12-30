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

namespace Sylius\Core\Symfony\Validator\Constraints;

use Symfony\Component\Validator\Attribute\HasNamedArguments;
use Symfony\Component\Validator\Constraint;

#[\Attribute]
final class OrderShippingMethodEligibility extends Constraint
{
    /**
     * @param array<string, mixed>|null $options
     * @param array<string>|null $groups
     */
    #[HasNamedArguments]
    public function __construct(
        ?array $options = null,
        public string $message = 'sylius.order.shipping_method_eligibility',
        public string $methodNotAvailableMessage = 'sylius.order.shipping_method_not_available',
        ?array $groups = null,
        mixed $payload = null,
    ) {
        if (\is_array($options)) {
            trigger_deprecation(
                'sylius/core-bundle',
                '2.3',
                'Passing an array of options to configure the "%s" constraint is deprecated and will be removed in Sylius 3.0, use named arguments instead.',
                static::class,
            );

            $this->message = $options['message'] ?? $this->message;
            $this->methodNotAvailableMessage = $options['methodNotAvailableMessage'] ?? $this->methodNotAvailableMessage;
            $groups ??= $options['groups'] ?? null;
            $payload ??= $options['payload'] ?? null;
        }

        parent::__construct(groups: $groups, payload: $payload);
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getMethodNotAvailableMessage(): string
    {
        return $this->methodNotAvailableMessage;
    }

    public function validatedBy(): string
    {
        return 'sylius_order_shipping_method_eligibility_validator';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Validator\Constraints\OrderShippingMethodEligibility::class, false)) {
    class_alias(OrderShippingMethodEligibility::class, \Sylius\Bundle\CoreBundle\Validator\Constraints\OrderShippingMethodEligibility::class);
}
