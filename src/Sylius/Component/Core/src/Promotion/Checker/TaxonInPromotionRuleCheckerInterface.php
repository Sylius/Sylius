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

use Sylius\Core\Model\TaxonInterface;

interface TaxonInPromotionRuleCheckerInterface
{
    public function isInUse(TaxonInterface $taxon): bool;
}

if (!interface_exists(\Sylius\Component\Core\Promotion\Checker\TaxonInPromotionRuleCheckerInterface::class, false)) {
    class_alias(TaxonInPromotionRuleCheckerInterface::class, \Sylius\Component\Core\Promotion\Checker\TaxonInPromotionRuleCheckerInterface::class);
}
