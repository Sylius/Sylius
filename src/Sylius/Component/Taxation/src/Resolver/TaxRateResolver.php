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

namespace Sylius\Taxation\Resolver;

use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Sylius\Taxation\Checker\TaxRateDateEligibilityCheckerInterface;
use Sylius\Taxation\Model\TaxableInterface;
use Sylius\Taxation\Model\TaxRateInterface;

class TaxRateResolver implements TaxRateResolverInterface
{
    /** @param RepositoryInterface<TaxRateInterface> $taxRateRepository */
    public function __construct(
        protected RepositoryInterface $taxRateRepository,
        protected TaxRateDateEligibilityCheckerInterface $taxRateDateChecker,
    ) {
    }

    public function resolve(TaxableInterface $taxable, array $criteria = []): ?TaxRateInterface
    {
        if (null === $category = $taxable->getTaxCategory()) {
            return null;
        }

        $criteria = array_merge(['category' => $category], $criteria);

        $taxRates = $this->taxRateRepository->findBy($criteria);

        foreach ($taxRates as $taxRate) {
            if ($this->taxRateDateChecker->isEligible($taxRate)) {
                return $taxRate;
            }
        }

        return null;
    }
}

if (!class_exists(\Sylius\Component\Taxation\Resolver\TaxRateResolver::class, false)) {
    class_alias(TaxRateResolver::class, \Sylius\Component\Taxation\Resolver\TaxRateResolver::class);
}
