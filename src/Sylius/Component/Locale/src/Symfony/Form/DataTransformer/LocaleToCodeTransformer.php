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

namespace Sylius\Locale\Symfony\Form\DataTransformer;

use Sylius\Locale\Model\LocaleInterface;
use Sylius\Locale\Provider\LocaleCollectionProviderInterface;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/** @phpstan-ignore-next-line */
final class LocaleToCodeTransformer implements DataTransformerInterface
{
    public function __construct(private LocaleCollectionProviderInterface $localesProvider)
    {
    }

    public function transform(mixed $value): ?string
    {
        if (!$value instanceof LocaleInterface) {
            return null;
        }

        return $value->getCode();
    }

    public function reverseTransform(mixed $value): ?LocaleInterface
    {
        if (!is_string($value)) {
            return null;
        }

        return $this->getLocaleByCode($value);
    }

    private function getLocaleByCode(string $localeCode): LocaleInterface
    {
        $locales = $this->localesProvider->getAll();

        if (!isset($locales[$localeCode])) {
            throw new TransformationFailedException(sprintf('Locale with code "%s" does not exist.', $localeCode));
        }

        return $locales[$localeCode];
    }
}

if (!class_exists(\Sylius\Bundle\LocaleBundle\Form\DataTransformer\LocaleToCodeTransformer::class, false)) {
    class_alias(LocaleToCodeTransformer::class, \Sylius\Bundle\LocaleBundle\Form\DataTransformer\LocaleToCodeTransformer::class);
}
