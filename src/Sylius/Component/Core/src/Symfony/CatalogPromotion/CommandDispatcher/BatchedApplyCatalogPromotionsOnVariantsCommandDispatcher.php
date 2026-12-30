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

namespace Sylius\Core\Symfony\CatalogPromotion\CommandDispatcher;

use Sylius\Core\CatalogPromotion\Command\ApplyCatalogPromotionsOnVariants;
use Sylius\Core\CatalogPromotion\CommandDispatcher\ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class BatchedApplyCatalogPromotionsOnVariantsCommandDispatcher implements ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface
{
    public function __construct(
        private MessageBusInterface $messageBus,
        private int $size,
    ) {
    }

    public function updateVariants(array $variantsCodes): void
    {
        $batchedVariants = array_chunk($variantsCodes, $this->size);

        foreach ($batchedVariants as $batch) {
            $this->messageBus->dispatch(new ApplyCatalogPromotionsOnVariants($batch));
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\CommandDispatcher\BatchedApplyCatalogPromotionsOnVariantsCommandDispatcher::class, false)) {
    class_alias(BatchedApplyCatalogPromotionsOnVariantsCommandDispatcher::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\CommandDispatcher\BatchedApplyCatalogPromotionsOnVariantsCommandDispatcher::class);
}
