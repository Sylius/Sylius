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

namespace Sylius\Locale\Symfony\Context;

use Sylius\Locale\Context\LocaleContextInterface;
use Sylius\Locale\Context\LocaleNotFoundException;
use Sylius\Locale\Provider\LocaleProviderInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Locale context implementation based on Symfony Request's language negotiation (RFC 4647 based).
 *
 * @see Request::getPreferredLanguage()
 */
final class RequestHeaderBasedLocaleContext implements LocaleContextInterface, ResetInterface
{
    private const NO_CODE_VALID_STUB = 'no_Code';

    /** @var array<array-key, string> */
    private array $availableLocalesCodes = [];

    public function __construct(private RequestStack $requestStack, private LocaleProviderInterface $localeProvider)
    {
    }

    public function getLocaleCode(): string
    {
        $request = $this->requestStack->getMainRequest();
        if (null === $request) {
            throw new LocaleNotFoundException('No main request available.');
        }

        if ([] === $this->availableLocalesCodes) {
            $this->availableLocalesCodes = array_unique(array_merge(
                [$this->localeProvider->getDefaultLocaleCode()],
                $this->localeProvider->getAvailableLocalesCodes(),
            ));
        }

        // Request::getPreferredLanguage() returns first available locale code if none matches. To allow detection of
        // this unwanted behavior, we will prepend special locale code to the list of available locale codes.
        $prependedAvailableLocalesCodes = array_merge([self::NO_CODE_VALID_STUB], $this->availableLocalesCodes);

        $bestLocaleCode = $request->getPreferredLanguage($prependedAvailableLocalesCodes);

        if (self::NO_CODE_VALID_STUB !== $bestLocaleCode && in_array($bestLocaleCode, $this->availableLocalesCodes, strict: true)) {
            return $bestLocaleCode;
        }

        // Symfony 8+ stripped a numeric region subtag (UN M.49, e.g. "150" in "en_150") and returned only the
        // language prefix. In both cases, fall back to prefix matching across all preferred languages.
        foreach ($request->getLanguages() as $language) {
            $localesMatchingLanguagePrefix = array_values(array_filter(
                $this->availableLocalesCodes,
                static fn (string $code): bool => str_starts_with($code, $language . '_'),
            ));

            if ([] !== $localesMatchingLanguagePrefix) {
                return $localesMatchingLanguagePrefix[0];
            }
        }

        throw new LocaleNotFoundException(sprintf(
            'None of the available locales is acceptable: "%s".',
            implode('", "', $this->availableLocalesCodes),
        ));
    }

    public function reset(): void
    {
        $this->availableLocalesCodes = [];
    }
}

if (!class_exists(\Sylius\Bundle\LocaleBundle\Context\RequestHeaderBasedLocaleContext::class, false)) {
    class_alias(RequestHeaderBasedLocaleContext::class, \Sylius\Bundle\LocaleBundle\Context\RequestHeaderBasedLocaleContext::class);
}
