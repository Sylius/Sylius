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

namespace Sylius\Promotion\Model;

interface CountablePromotionSubjectInterface extends PromotionSubjectInterface
{
    public function getPromotionSubjectCount(): int;
}

if (!interface_exists(\Sylius\Component\Promotion\Model\CountablePromotionSubjectInterface::class, false)) {
    class_alias(CountablePromotionSubjectInterface::class, \Sylius\Component\Promotion\Model\CountablePromotionSubjectInterface::class);
}
