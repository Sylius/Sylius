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

namespace Sylius\Core\Statistics\Provider;

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Repository\CustomerRepositoryInterface;
use Sylius\Core\Repository\OrderRepositoryInterface;
use Sylius\Core\Statistics\ValueObject\BusinessActivitySummary;

class BusinessActivitySummaryProvider implements BusinessActivitySummaryProviderInterface
{
    /**
     * @param OrderRepositoryInterface<OrderInterface> $orderRepository
     * @param CustomerRepositoryInterface<CustomerInterface> $customerRepository
     */
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private CustomerRepositoryInterface $customerRepository,
    ) {
    }

    public function provide(\DatePeriod $datePeriod, ChannelInterface $channel): BusinessActivitySummary
    {
        return new BusinessActivitySummary(
            $this
                ->orderRepository
                ->getTotalPaidSalesForChannelInPeriod($channel, $datePeriod->getStartDate(), $datePeriod->getEndDate()),
            $this
                ->orderRepository
                ->countPaidForChannelInPeriod($channel, $datePeriod->getStartDate(), $datePeriod->getEndDate()),
            $this
                ->customerRepository
                ->countCustomersInPeriod($datePeriod->getStartDate(), $datePeriod->getEndDate()),
        );
    }
}

if (!class_exists(\Sylius\Component\Core\Statistics\Provider\BusinessActivitySummaryProvider::class, false)) {
    class_alias(BusinessActivitySummaryProvider::class, \Sylius\Component\Core\Statistics\Provider\BusinessActivitySummaryProvider::class);
}
