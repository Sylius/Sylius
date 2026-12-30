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

namespace Sylius\Core\Symfony\Fixture\Factory;

use Faker\Factory;
use Faker\Generator;
use Sylius\Component\Channel\Repository\ChannelRepositoryInterface;
use Sylius\Component\Locale\Model\LocaleInterface;
use Sylius\Component\Promotion\Model\CatalogPromotionActionInterface;
use Sylius\Component\Promotion\Model\CatalogPromotionScopeInterface;
use Sylius\Core\Fixture\Factory\ExampleFactoryInterface;
use Sylius\Core\Formatter\StringInflector;
use Sylius\Core\Model\CatalogPromotionInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Symfony\Fixture\OptionsResolver\LazyOption;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Sylius\Resource\Factory\FactoryInterface;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

/** @implements ExampleFactoryInterface<CatalogPromotionInterface> */
class CatalogPromotionExampleFactory extends AbstractExampleFactory implements ExampleFactoryInterface
{
    protected Generator $faker;

    protected OptionsResolver $optionsResolver;

    /**
     * @param FactoryInterface<CatalogPromotionInterface> $catalogPromotionFactory
     * @param RepositoryInterface<LocaleInterface> $localeRepository
     * @param ChannelRepositoryInterface<ChannelInterface> $channelRepository
     * @param ExampleFactoryInterface<CatalogPromotionActionInterface> $catalogPromotionActionExampleFactory
     * @param ExampleFactoryInterface<CatalogPromotionScopeInterface> $catalogPromotionScopeExampleFactory
     */
    public function __construct(
        protected readonly FactoryInterface $catalogPromotionFactory,
        protected readonly RepositoryInterface $localeRepository,
        protected readonly ChannelRepositoryInterface $channelRepository,
        protected readonly ExampleFactoryInterface $catalogPromotionScopeExampleFactory,
        protected readonly ExampleFactoryInterface $catalogPromotionActionExampleFactory,
    ) {
        $this->faker = Factory::create();
        $this->optionsResolver = new OptionsResolver();

        $this->configureOptions($this->optionsResolver);
    }

    public function create(array $options = []): CatalogPromotionInterface
    {
        $options = $this->optionsResolver->resolve($options);

        /** @var CatalogPromotionInterface $catalogPromotion */
        $catalogPromotion = $this->catalogPromotionFactory->createNew();
        $catalogPromotion->setCode($options['code']);
        $catalogPromotion->setName($options['name']);

        if (isset($options['start_date'])) {
            $catalogPromotion->setStartDate(new \DateTime($options['start_date']));
        }

        if (isset($options['end_date'])) {
            $catalogPromotion->setEndDate(new \DateTime($options['end_date']));
        }

        $catalogPromotion->setEnabled($options['enabled']);
        $catalogPromotion->setPriority($options['priority'] ?? 0);
        $catalogPromotion->setExclusive($options['exclusive'] ?? false);

        foreach ($this->getLocales() as $localeCode) {
            $catalogPromotion->setCurrentLocale($localeCode);
            $catalogPromotion->setFallbackLocale($localeCode);

            $catalogPromotion->setLabel($options['label']);
            $catalogPromotion->setDescription($options['description']);
        }

        foreach ($options['channels'] as $channel) {
            $catalogPromotion->addChannel($channel);
        }

        if (isset($options['scopes'])) {
            foreach ($options['scopes'] as $scope) {
                /** @var CatalogPromotionScopeInterface $catalogPromotionScope */
                $catalogPromotionScope = $this->catalogPromotionScopeExampleFactory->create($scope);
                $catalogPromotionScope->setCatalogPromotion($catalogPromotion);
                $catalogPromotion->addScope($catalogPromotionScope);
            }
        }

        if (isset($options['actions'])) {
            foreach ($options['actions'] as $action) {
                /** @var CatalogPromotionActionInterface $catalogPromotionAction */
                $catalogPromotionAction = $this->catalogPromotionActionExampleFactory->create($action);
                $catalogPromotionAction->setCatalogPromotion($catalogPromotion);
                $catalogPromotion->addAction($catalogPromotionAction);
            }
        }

        return $catalogPromotion;
    }

    protected function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefault('code', fn (Options $options): string => StringInflector::nameToCode($options['name']))
            ->setNormalizer('code', static function (Options $options, ?string $code): string {
                if ($code === null) {
                    return StringInflector::nameToCode($options['name']);
                }

                return $code;
            })
            ->setDefault('name', fn (Options $options): string => (string) $this->faker->words(3, true))
            ->setDefault('label', fn (Options $options): string => $options['name'])
            ->setDefault('description', fn (Options $options): string => $this->faker->sentence())
            ->setDefault('channels', LazyOption::all($this->channelRepository))
            ->setAllowedTypes('channels', 'array')
            ->setNormalizer('channels', LazyOption::findBy($this->channelRepository, 'code'))
            ->setDefined('scopes')
            ->setDefined('actions')
            ->setDefault('priority', 0)
            ->setAllowedTypes('priority', ['integer', 'null'])
            ->setDefault('exclusive', false)
            ->setAllowedTypes('exclusive', ['boolean', 'null'])
            ->setDefault('start_date', null)
            ->setAllowedTypes('start_date', ['string', 'null'])
            ->setDefault('end_date', null)
            ->setAllowedTypes('end_date', ['string', 'null'])
            ->setDefault('enabled', true)
            ->setAllowedTypes('enabled', 'boolean')
        ;
    }

    /** @return iterable<string> */
    private function getLocales(): iterable
    {
        /** @var LocaleInterface[] $locales */
        $locales = $this->localeRepository->findAll();
        foreach ($locales as $locale) {
            yield $locale->getCode();
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Fixture\Factory\CatalogPromotionExampleFactory::class, false)) {
    class_alias(CatalogPromotionExampleFactory::class, \Sylius\Bundle\CoreBundle\Fixture\Factory\CatalogPromotionExampleFactory::class);
}
