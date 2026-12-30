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

use Sylius\Component\Order\Modifier\OrderItemQuantityModifierInterface;
use Sylius\Component\Product\Resolver\ProductVariantResolverInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Model\OrderItemInterface;
use Sylius\Core\Model\ProductInterface;
use Sylius\Core\Model\ProductVariantInterface;
use Sylius\Resource\Factory\FactoryInterface;
use Webmozart\Assert\Assert;

/**
 * @template T of OrderItemInterface
 *
 * @implements CartItemFactoryInterface<T>
 */
final readonly class CartItemFactory implements CartItemFactoryInterface
{
    /** @param FactoryInterface<T> $decoratedFactory */
    public function __construct(
        private FactoryInterface $decoratedFactory,
        private ProductVariantResolverInterface $variantResolver,
        private OrderItemQuantityModifierInterface $orderItemQuantityModifier,
    ) {
    }

    public function createNew(): OrderItemInterface
    {
        return $this->decoratedFactory->createNew();
    }

    public function createForProduct(ProductInterface $product): OrderItemInterface
    {
        /** @var OrderItemInterface $cartItem */
        $cartItem = $this->createNew();
        $variant = $this->variantResolver->getVariant($product);
        Assert::nullOrIsInstanceOf($variant, ProductVariantInterface::class);
        $cartItem->setVariant($variant);
        $this->orderItemQuantityModifier->modify($cartItem, 1);

        return $cartItem;
    }

    public function createForCart(OrderInterface $order): OrderItemInterface
    {
        /** @var OrderItemInterface $cartItem */
        $cartItem = $this->createNew();
        $cartItem->setOrder($order);

        return $cartItem;
    }
}

if (!class_exists(\Sylius\Component\Core\Factory\CartItemFactory::class, false)) {
    class_alias(CartItemFactory::class, \Sylius\Component\Core\Factory\CartItemFactory::class);
}
