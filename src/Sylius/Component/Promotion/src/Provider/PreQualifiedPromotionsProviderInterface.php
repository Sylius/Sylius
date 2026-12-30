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

use Sylius\Promotion\Model\PromotionInterface;
use Sylius\Promotion\Model\PromotionSubjectInterface;

interface PreQualifiedPromotionsProviderInterface
{
    /**
     * @return PromotionInterface[]
     */
    public function getPromotions(PromotionSubjectInterface $subject): array;
}

if (!interface_exists(\Sylius\Component\Promotion\Provider\PreQualifiedPromotionsProviderInterface::class, false)) {
    class_alias(PreQualifiedPromotionsProviderInterface::class, \Sylius\Component\Promotion\Provider\PreQualifiedPromotionsProviderInterface::class);
}
