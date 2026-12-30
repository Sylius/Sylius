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

namespace Sylius\Core\Factory;

use Sylius\Component\Promotion\Model\PromotionActionInterface;
use Sylius\Core\Promotion\Action\FixedDiscountPromotionActionCommand;
use Sylius\Core\Promotion\Action\PercentageDiscountPromotionActionCommand;
use Sylius\Core\Promotion\Action\ShippingPercentageDiscountPromotionActionCommand;
use Sylius\Core\Promotion\Action\UnitFixedDiscountPromotionActionCommand;
use Sylius\Core\Promotion\Action\UnitPercentageDiscountPromotionActionCommand;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of PromotionActionInterface
 *
 * @implements PromotionActionFactoryInterface<PromotionActionInterface>
 */
final class PromotionActionFactory implements PromotionActionFactoryInterface
{
    /**
     * @param FactoryInterface<T> $decoratedFactory
     */
    public function __construct(private FactoryInterface $decoratedFactory)
    {
    }

    public function createNew(): PromotionActionInterface
    {
        return $this->decoratedFactory->createNew();
    }

    public function createFixedDiscount(int $amount, string $channelCode): PromotionActionInterface
    {
        return $this->createAction(
            FixedDiscountPromotionActionCommand::TYPE,
            [$channelCode => ['amount' => $amount]],
        );
    }

    public function createUnitFixedDiscount(int $amount, string $channelCode): PromotionActionInterface
    {
        return $this->createAction(
            UnitFixedDiscountPromotionActionCommand::TYPE,
            [$channelCode => ['amount' => $amount]],
        );
    }

    public function createPercentageDiscount(float $percentage): PromotionActionInterface
    {
        return $this->createAction(
            PercentageDiscountPromotionActionCommand::TYPE,
            ['percentage' => $percentage],
        );
    }

    public function createUnitPercentageDiscount(float $percentage, string $channelCode): PromotionActionInterface
    {
        return $this->createAction(
            UnitPercentageDiscountPromotionActionCommand::TYPE,
            [$channelCode => ['percentage' => $percentage]],
        );
    }

    public function createShippingPercentageDiscount(float $percentage): PromotionActionInterface
    {
        return $this->createAction(
            ShippingPercentageDiscountPromotionActionCommand::TYPE,
            ['percentage' => $percentage],
        );
    }

    /** @param array<string, mixed> $configuration */
    private function createAction(string $type, array $configuration): PromotionActionInterface
    {
        /** @var PromotionActionInterface $action */
        $action = $this->createNew();
        $action->setType($type);
        $action->setConfiguration($configuration);

        return $action;
    }
}

if (!class_exists(\Sylius\Component\Core\Factory\PromotionActionFactory::class, false)) {
    class_alias(PromotionActionFactory::class, \Sylius\Component\Core\Factory\PromotionActionFactory::class);
}
