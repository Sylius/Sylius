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

namespace Sylius\Core\CatalogPromotion\Processor;

use Sylius\Abstraction\StateMachine\StateMachineInterface;
use Sylius\Component\Promotion\Model\CatalogPromotionTransitions;
use Sylius\Core\CatalogPromotion\Checker\CatalogPromotionEligibilityCheckerInterface;
use Sylius\Core\Model\CatalogPromotionInterface;

final class CatalogPromotionStateProcessor implements CatalogPromotionStateProcessorInterface
{
    public function __construct(
        private CatalogPromotionEligibilityCheckerInterface $catalogPromotionEligibilityChecker,
        private StateMachineInterface $stateMachine,
    ) {
    }

    public function process(CatalogPromotionInterface $catalogPromotion): void
    {
        if ($this->stateMachine->can($catalogPromotion, CatalogPromotionTransitions::GRAPH, CatalogPromotionTransitions::TRANSITION_PROCESS)) {
            $this->stateMachine->apply($catalogPromotion, CatalogPromotionTransitions::GRAPH, CatalogPromotionTransitions::TRANSITION_PROCESS);

            return;
        }

        if (!$this->catalogPromotionEligibilityChecker->isCatalogPromotionEligible($catalogPromotion)) {
            if ($this->stateMachine->can($catalogPromotion, CatalogPromotionTransitions::GRAPH, CatalogPromotionTransitions::TRANSITION_DEACTIVATE)) {
                $this->stateMachine->apply($catalogPromotion, CatalogPromotionTransitions::GRAPH, CatalogPromotionTransitions::TRANSITION_DEACTIVATE);
            }

            return;
        }

        if ($this->stateMachine->can($catalogPromotion, CatalogPromotionTransitions::GRAPH, CatalogPromotionTransitions::TRANSITION_ACTIVATE)) {
            $this->stateMachine->apply($catalogPromotion, CatalogPromotionTransitions::GRAPH, CatalogPromotionTransitions::TRANSITION_ACTIVATE);
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\CatalogPromotionStateProcessor::class, false)) {
    class_alias(CatalogPromotionStateProcessor::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\CatalogPromotionStateProcessor::class);
}
