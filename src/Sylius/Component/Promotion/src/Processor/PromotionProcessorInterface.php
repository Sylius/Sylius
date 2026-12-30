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

namespace Sylius\Promotion\Processor;

use Sylius\Promotion\Model\PromotionSubjectInterface;

interface PromotionProcessorInterface
{
    public function process(PromotionSubjectInterface $subject): void;
}

if (!interface_exists(\Sylius\Component\Promotion\Processor\PromotionProcessorInterface::class, false)) {
    class_alias(PromotionProcessorInterface::class, \Sylius\Component\Promotion\Processor\PromotionProcessorInterface::class);
}
