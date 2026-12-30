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

namespace Sylius\Shipping\Symfony\Validator\Constraint;

use Symfony\Component\Validator\Attribute\HasNamedArguments;
use Symfony\Component\Validator\Constraint;

#[\Attribute]
final class ShippingMethodRule extends Constraint
{
    /** @deprecated since Sylius 2.3, use $invalidTypeMessage instead. It will be removed in Sylius 3.0. */
    public string $invalidType = 'sylius.shipping_method.rule.invalid_type';

    /**
     * @param array<string, mixed>|null $options
     * @param array<string>|null $groups
     */
    #[HasNamedArguments]
    public function __construct(
        ?array $options = null,
        public string $invalidTypeMessage = 'sylius.shipping_method.rule.invalid_type',
        ?string $invalidType = null,
        ?array $groups = null,
        mixed $payload = null,
    ) {
        if (\is_array($options)) {
            trigger_deprecation(
                'sylius/shipping-bundle',
                '2.3',
                'Passing an array of options to configure the "%s" constraint is deprecated and will be removed in Sylius 3.0, use named arguments instead.',
                static::class,
            );

            $this->invalidTypeMessage = $options['invalidTypeMessage'] ?? $this->invalidTypeMessage;
            $invalidType ??= $options['invalidType'] ?? null;
            $groups ??= $options['groups'] ?? null;
            $payload ??= $options['payload'] ?? null;
        }

        if (null !== $invalidType) {
            trigger_deprecation(
                'sylius/shipping-bundle',
                '2.3',
                'The "invalidType" option of the "%s" constraint is deprecated and will be removed in Sylius 3.0, use "invalidTypeMessage" instead.',
                static::class,
            );

            $this->invalidTypeMessage = $invalidType;
        }

        parent::__construct(groups: $groups, payload: $payload);
        $this->invalidType = $this->invalidTypeMessage;
    }

    public function validatedBy(): string
    {
        return 'sylius_shipping_method_rule';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}

if (!class_exists(\Sylius\Bundle\ShippingBundle\Validator\Constraint\ShippingMethodRule::class, false)) {
    class_alias(ShippingMethodRule::class, \Sylius\Bundle\ShippingBundle\Validator\Constraint\ShippingMethodRule::class);
}
