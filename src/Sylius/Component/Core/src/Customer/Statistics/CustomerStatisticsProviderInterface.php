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

namespace Sylius\Core\Customer\Statistics;

use Sylius\Core\Model\CustomerInterface;

interface CustomerStatisticsProviderInterface
{
    public function getCustomerStatistics(CustomerInterface $customer): CustomerStatistics;
}

if (!interface_exists(\Sylius\Component\Core\Customer\Statistics\CustomerStatisticsProviderInterface::class, false)) {
    class_alias(CustomerStatisticsProviderInterface::class, \Sylius\Component\Core\Customer\Statistics\CustomerStatisticsProviderInterface::class);
}
