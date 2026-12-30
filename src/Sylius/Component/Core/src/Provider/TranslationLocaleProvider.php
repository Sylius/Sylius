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

namespace Sylius\Core\Provider;

use Sylius\Component\Locale\Model\LocaleInterface;
use Sylius\Component\Locale\Provider\LocaleCollectionProviderInterface;
use Sylius\Resource\Translation\Provider\TranslationLocaleProviderInterface;

final class TranslationLocaleProvider implements TranslationLocaleProviderInterface
{
    public function __construct(
        private LocaleCollectionProviderInterface $localeRepository,
        private string $defaultLocaleCode,
    ) {
    }

    public function getDefinedLocalesCodes(): array
    {
        $locales = $this->localeRepository->getAll();

        $localeCodes = array_map(
            static function (LocaleInterface $locale): string {
                return (string) $locale->getCode();
            },
            $locales,
        );

        $key = array_search($this->defaultLocaleCode, $localeCodes, true);

        if ($key === false || $key === 0) {
            return $localeCodes;
        }

        unset($localeCodes[$key]);
        array_unshift($localeCodes, $this->defaultLocaleCode);

        return $localeCodes;
    }

    public function getDefaultLocaleCode(): string
    {
        return $this->defaultLocaleCode;
    }
}

if (!class_exists(\Sylius\Component\Core\Provider\TranslationLocaleProvider::class, false)) {
    class_alias(TranslationLocaleProvider::class, \Sylius\Component\Core\Provider\TranslationLocaleProvider::class);
}
