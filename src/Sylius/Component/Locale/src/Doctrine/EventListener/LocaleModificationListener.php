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

namespace Sylius\Locale\Doctrine\EventListener;

use Sylius\Locale\Provider\CachedLocaleCollectionProvider;
use Symfony\Contracts\Cache\CacheInterface;

final class LocaleModificationListener
{
    public function __construct(private CacheInterface $cache)
    {
    }

    public function invalidateCachedLocales(): void
    {
        $this->cache->delete(CachedLocaleCollectionProvider::LOCALES_CACHE_KEY);
    }
}

if (!class_exists(\Sylius\Bundle\LocaleBundle\Doctrine\EventListener\LocaleModificationListener::class, false)) {
    class_alias(LocaleModificationListener::class, \Sylius\Bundle\LocaleBundle\Doctrine\EventListener\LocaleModificationListener::class);
}
