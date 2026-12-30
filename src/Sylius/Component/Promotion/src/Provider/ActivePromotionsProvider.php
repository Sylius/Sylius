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

namespace Sylius\Promotion\Provider;

use Sylius\Promotion\Model\PromotionSubjectInterface;
use Sylius\Promotion\Repository\PromotionRepositoryInterface;

final class ActivePromotionsProvider implements PreQualifiedPromotionsProviderInterface
{
    public function __construct(private PromotionRepositoryInterface $promotionRepository)
    {
    }

    public function getPromotions(PromotionSubjectInterface $subject): array
    {
        return $this->promotionRepository->findActive();
    }
}

if (!class_exists(\Sylius\Component\Promotion\Provider\ActivePromotionsProvider::class, false)) {
    class_alias(ActivePromotionsProvider::class, \Sylius\Component\Promotion\Provider\ActivePromotionsProvider::class);
}
