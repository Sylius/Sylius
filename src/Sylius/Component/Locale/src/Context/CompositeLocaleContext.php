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

namespace Sylius\Locale\Context;

use Laminas\Stdlib\PriorityQueue;

final class CompositeLocaleContext implements LocaleContextInterface
{
    /** @var PriorityQueue<LocaleContextInterface> */
    private PriorityQueue $localeContexts;

    public function __construct()
    {
        $this->localeContexts = new PriorityQueue();
    }

    public function addContext(LocaleContextInterface $localeContext, int $priority = 0): void
    {
        $this->localeContexts->insert($localeContext, $priority);
    }

    public function getLocaleCode(): string
    {
        $lastException = null;

        foreach ($this->localeContexts as $localeContext) {
            try {
                return $localeContext->getLocaleCode();
            } catch (LocaleNotFoundException $exception) {
                $lastException = $exception;

                continue;
            }
        }

        throw new LocaleNotFoundException(null, $lastException);
    }
}

if (!class_exists(\Sylius\Component\Locale\Context\CompositeLocaleContext::class, false)) {
    class_alias(CompositeLocaleContext::class, \Sylius\Component\Locale\Context\CompositeLocaleContext::class);
}
