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

namespace Sylius\Core\Promotion\Updater\Rule;

use Sylius\Core\Model\TaxonInterface;

interface TaxonAwareRuleUpdaterInterface
{
    /** @return array<array-key, string> */
    public function updateAfterDeletingTaxon(TaxonInterface $taxon): array;
}

if (!interface_exists(\Sylius\Component\Core\Promotion\Updater\Rule\TaxonAwareRuleUpdaterInterface::class, false)) {
    class_alias(TaxonAwareRuleUpdaterInterface::class, \Sylius\Component\Core\Promotion\Updater\Rule\TaxonAwareRuleUpdaterInterface::class);
}
