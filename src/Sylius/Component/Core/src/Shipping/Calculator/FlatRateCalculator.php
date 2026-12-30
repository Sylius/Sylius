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

namespace Sylius\Core\Shipping\Calculator;

use Sylius\Component\Shipping\Calculator\CalculatorInterface;
use Sylius\Component\Shipping\Model\ShipmentInterface as BaseShipmentInterface;
use Sylius\Core\Exception\MissingChannelConfigurationException;
use Sylius\Core\Model\ShipmentInterface;
use Webmozart\Assert\Assert;

final class FlatRateCalculator implements CalculatorInterface
{
    /** @throws MissingChannelConfigurationException */
    public function calculate(BaseShipmentInterface $subject, array $configuration): int
    {
        Assert::isInstanceOf($subject, ShipmentInterface::class);

        $channelCode = $subject->getOrder()->getChannel()->getCode();

        if (!isset($configuration[$channelCode])) {
            throw new MissingChannelConfigurationException(sprintf(
                'Channel %s has no amount defined for shipping method %s',
                $subject->getOrder()->getChannel()->getName(),
                $subject->getMethod()->getName(),
            ));
        }

        return (int) $configuration[$channelCode]['amount'];
    }

    public function getType(): string
    {
        return 'flat_rate';
    }
}

if (!class_exists(\Sylius\Component\Core\Shipping\Calculator\FlatRateCalculator::class, false)) {
    class_alias(FlatRateCalculator::class, \Sylius\Component\Core\Shipping\Calculator\FlatRateCalculator::class);
}
