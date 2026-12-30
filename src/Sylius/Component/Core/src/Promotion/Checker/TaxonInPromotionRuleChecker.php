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

namespace Sylius\Core\Promotion\Checker;

use Sylius\Component\Promotion\Model\PromotionRuleInterface;
use Sylius\Core\Model\TaxonInterface;
use Sylius\Core\Promotion\Checker\Rule\TotalOfItemsFromTaxonRuleChecker;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

final class TaxonInPromotionRuleChecker implements TaxonInPromotionRuleCheckerInterface
{
    /** @param RepositoryInterface<PromotionRuleInterface> $promotionRuleRepository */
    public function __construct(private RepositoryInterface $promotionRuleRepository)
    {
    }

    public function isInUse(TaxonInterface $taxon): bool
    {
        $promotionRules = $this->promotionRuleRepository->findBy(['type' => TotalOfItemsFromTaxonRuleChecker::TYPE]);

        /** @var PromotionRuleInterface $promotionRule */
        foreach ($promotionRules as $promotionRule) {
            $configuration = $promotionRule->getConfiguration();

            foreach ($configuration as $key => $value) {
                if (isset($value['taxon']) && $taxon->getCode() === $value['taxon']) {
                    return true;
                }
            }
        }

        return false;
    }
}

if (!class_exists(\Sylius\Component\Core\Promotion\Checker\TaxonInPromotionRuleChecker::class, false)) {
    class_alias(TaxonInPromotionRuleChecker::class, \Sylius\Component\Core\Promotion\Checker\TaxonInPromotionRuleChecker::class);
}
