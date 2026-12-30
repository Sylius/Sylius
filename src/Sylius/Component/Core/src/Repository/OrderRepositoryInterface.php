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

namespace Sylius\Core\Repository;

use Doctrine\ORM\QueryBuilder;
use Sylius\Component\Order\Model\OrderInterface as BaseOrderInterface;
use Sylius\Component\Order\Repository\OrderRepositoryInterface as BaseOrderRepositoryInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Model\PromotionCouponInterface;

/**
 * @template T of OrderInterface
 *
 * @extends BaseOrderRepositoryInterface<T>
 */
interface OrderRepositoryInterface extends BaseOrderRepositoryInterface
{
    public function createListQueryBuilder(): QueryBuilder;

    /**
     * @param array<string, mixed>|null $criteria
     */
    public function createCriteriaAwareSearchListQueryBuilder(?array $criteria): QueryBuilder;

    /**
     * @param array<string, mixed>|null $criteria
     */
    public function createByCustomerIdCriteriaAwareQueryBuilder(?array $criteria, string $customerId): QueryBuilder;

    public function createByCustomerAndChannelIdQueryBuilder(mixed $customerId, mixed $channelId): QueryBuilder;

    /** @deprecated since Sylius 2.3 and will be removed in Sylius 3.0. Use countByCustomerAndCouponSince() instead. */
    public function countByCustomerAndCoupon(CustomerInterface $customer, PromotionCouponInterface $coupon): int;

    public function countByCustomerAndCouponSince(
        CustomerInterface $customer,
        PromotionCouponInterface $coupon,
        ?\DateTimeInterface $since,
    ): int;

    public function countByCustomer(CustomerInterface $customer): int;

    public function findOrderById(mixed $id): ?OrderInterface;

    /**
     * @return array|OrderInterface[]
     */
    public function findByCustomer(CustomerInterface $customer): array;

    /**
     * @return array|OrderInterface[]
     */
    public function findForCustomerStatistics(CustomerInterface $customer): array;

    public function findOneForPayment(mixed $id): ?OrderInterface;

    public function findOneByNumberAndCustomer(string $number, CustomerInterface $customer): ?OrderInterface;

    public function findCartByChannel(mixed $id, ChannelInterface $channel): ?OrderInterface;

    public function findLatestCartByChannelAndCustomer(ChannelInterface $channel, CustomerInterface $customer): ?OrderInterface;

    public function findLatestNotEmptyCartByChannelAndCustomer(ChannelInterface $channel, CustomerInterface $customer): ?OrderInterface;

    public function getTotalSalesForChannel(ChannelInterface $channel): int;

    public function getTotalPaidSalesForChannel(ChannelInterface $channel): int;

    public function getTotalPaidSalesForChannelInPeriod(ChannelInterface $channel, \DateTimeInterface $startDate, \DateTimeInterface $endDate): int;

    public function countFulfilledByChannel(ChannelInterface $channel): int;

    public function countPaidByChannel(ChannelInterface $channel): int;

    public function countPaidForChannelInPeriod(ChannelInterface $channel, \DateTimeInterface $startDate, \DateTimeInterface $endDate): int;

    /**
     * @return array|OrderInterface[]
     */
    public function findLatestInChannel(int $count, ChannelInterface $channel): array;

    /**
     * @return array|OrderInterface[]
     */
    public function findOrdersUnpaidSince(\DateTimeInterface $terminalDate, ?int $limit = null): array;

    public function findCartForSummary(mixed $id): ?OrderInterface;

    public function findCartForAddressing(mixed $id): ?OrderInterface;

    public function findCartForSelectingShipping(mixed $id): ?OrderInterface;

    public function findCartForSelectingPayment(mixed $id): ?OrderInterface;

    public function findCartByTokenValue(string $tokenValue): ?BaseOrderInterface;

    public function findCartByTokenValueAndChannel(string $tokenValue, ChannelInterface $channel): ?BaseOrderInterface;

    /**
     * @param array<string, string> $groupBy
     *
     * @return array<array{total: int, year: int, month: int, day: int}>
     */
    public function getGroupedTotalPaidSalesForChannelInPeriod(
        ChannelInterface $channel,
        \DateTimeInterface $startDate,
        \DateTimeInterface $endDate,
        array $groupBy,
    ): array;

    /**
     * @param array<string, string> $groupBy
     *
     * @return array<array{paid_orders_count: int, year: int, month: int, day: int}>
     */
    public function countGroupedPaidForChannelInPeriod(
        ChannelInterface $channel,
        \DateTimeInterface $startDate,
        \DateTimeInterface $endDate,
        array $groupBy,
    ): array;

    public function findOneWithCompletedCheckout(string $tokenValue): ?OrderInterface;

    public function countNewByChannel(ChannelInterface $channel): int;
}

if (!interface_exists(\Sylius\Component\Core\Repository\OrderRepositoryInterface::class, false)) {
    class_alias(OrderRepositoryInterface::class, \Sylius\Component\Core\Repository\OrderRepositoryInterface::class);
}
