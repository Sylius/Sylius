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

namespace Sylius\Core\Symfony\EventListener;

use Sylius\Component\Channel\Repository\ChannelRepositoryInterface;
use Sylius\Core\Model\TaxonInterface;
use Sylius\Core\Promotion\Checker\TaxonInPromotionRuleCheckerInterface;
use Sylius\Core\Promotion\Updater\Rule\TaxonAwareRuleUpdaterInterface;
use Sylius\Core\Symfony\Provider\FlashBagProvider;
use Sylius\Resource\Symfony\EventDispatcher\GenericEvent;
use Symfony\Component\EventDispatcher\GenericEvent as SymfonyGenericEvent;
use Symfony\Component\HttpFoundation\RequestStack;
use Webmozart\Assert\Assert;

final class TaxonDeletionListener
{
    /** @var TaxonAwareRuleUpdaterInterface[] */
    private array $ruleUpdaters;

    public function __construct(
        private RequestStack $requestStack,
        private ChannelRepositoryInterface $channelRepository,
        private TaxonInPromotionRuleCheckerInterface $taxonInPromotionRuleChecker,
        TaxonAwareRuleUpdaterInterface ...$ruleUpdaters,
    ) {
        $this->ruleUpdaters = $ruleUpdaters;
    }

    public function protectFromRemovingMenuTaxon(SymfonyGenericEvent $event): void
    {
        $taxon = $event->getSubject();
        Assert::isInstanceOf($taxon, TaxonInterface::class);

        $channel = $this->channelRepository->findOneBy(['menuTaxon' => $taxon]);
        if ($channel !== null) {
            $flashes = FlashBagProvider::getFlashBag($this->requestStack);
            $flashes->add('error', 'sylius.taxon.menu_taxon_delete');

            $event->stopPropagation();
        }
    }

    public function protectFromRemovingTaxonInUseByPromotionRule(GenericEvent $event): void
    {
        $taxon = $event->getSubject();
        Assert::isInstanceOf($taxon, TaxonInterface::class);

        if ($this->taxonInPromotionRuleChecker->isInUse($taxon)) {
            $event->setMessageType('error');
            $event->setMessage('sylius.taxon.in_use_by_promotion_rule');
            $event->stopPropagation();
        }
    }

    public function removeTaxonFromPromotionRules(SymfonyGenericEvent $event): void
    {
        $taxon = $event->getSubject();
        Assert::isInstanceOf($taxon, TaxonInterface::class);

        $updatedPromotionCodes = [];
        foreach ($this->ruleUpdaters as $ruleUpdater) {
            $updatedPromotionCodes = array_merge($updatedPromotionCodes, $ruleUpdater->updateAfterDeletingTaxon($taxon));
        }

        if (!empty($updatedPromotionCodes)) {
            $flashes = FlashBagProvider::getFlashBag($this->requestStack);
            $flashes->add('info', [
                'message' => 'sylius.promotion.update_rules',
                'parameters' => ['%codes%' => implode(', ', array_unique($updatedPromotionCodes))],
            ]);
        }
    }

    public function handleRemovingRootTaxonAtPositionZero(SymfonyGenericEvent $event): void
    {
        /** @var TaxonInterface $taxon */
        $taxon = $event->getSubject();
        Assert::isInstanceOf($taxon, TaxonInterface::class);

        if ($taxon->getPosition() === 0) {
            $taxon->setPosition(-1);
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\TaxonDeletionListener::class, false)) {
    class_alias(TaxonDeletionListener::class, \Sylius\Bundle\CoreBundle\EventListener\TaxonDeletionListener::class);
}
