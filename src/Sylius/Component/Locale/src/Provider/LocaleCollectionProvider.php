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

namespace Sylius\Locale\Provider;

use Sylius\Locale\Model\LocaleInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

final class LocaleCollectionProvider implements LocaleCollectionProviderInterface
{
    /** @param RepositoryInterface<LocaleInterface> $localeRepository */
    public function __construct(private RepositoryInterface $localeRepository)
    {
    }

    public function getAll(): array
    {
        $locales = [];

        foreach ($this->localeRepository->findAll() as $locale) {
            $locales[$locale->getCode()] = $locale;
        }

        return $locales;
    }
}

if (!class_exists(\Sylius\Component\Locale\Provider\LocaleCollectionProvider::class, false)) {
    class_alias(LocaleCollectionProvider::class, \Sylius\Component\Locale\Provider\LocaleCollectionProvider::class);
}
