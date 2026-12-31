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

namespace Sylius\Locale\Symfony\Listener;

use Sylius\Locale\Context\LocaleContextInterface;
use Sylius\Locale\Context\LocaleNotFoundException;
use Sylius\Locale\Provider\LocaleProviderInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;

final class RequestLocaleSetter
{
    public function __construct(private LocaleContextInterface $localeContext, private LocaleProviderInterface $localeProvider)
    {
    }

    /**
     * @throws LocaleNotFoundException
     */
    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        $request->setLocale($this->localeContext->getLocaleCode());
        $request->setDefaultLocale($this->localeProvider->getDefaultLocaleCode());
    }
}

if (!class_exists(\Sylius\Bundle\LocaleBundle\Listener\RequestLocaleSetter::class, false)) {
    class_alias(RequestLocaleSetter::class, \Sylius\Bundle\LocaleBundle\Listener\RequestLocaleSetter::class);
}
