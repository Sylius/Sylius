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

namespace Tests\Sylius\Promotion\Symfony\Stub;

use Sylius\Promotion\Action\PromotionActionCommandInterface;
use Sylius\Promotion\Attribute\AsPromotionAction;
use Sylius\Promotion\Model\PromotionInterface;
use Sylius\Promotion\Model\PromotionSubjectInterface;

#[AsPromotionAction(type: 'test', label: 'Test', formType: 'SomeFormType', priority: 10)]
final class PromotionActionStub implements PromotionActionCommandInterface
{
    public function execute(PromotionSubjectInterface $subject, array $configuration, PromotionInterface $promotion): bool
    {
        return true;
    }

    public function revert(PromotionSubjectInterface $subject, array $configuration, PromotionInterface $promotion): void
    {
    }
}
