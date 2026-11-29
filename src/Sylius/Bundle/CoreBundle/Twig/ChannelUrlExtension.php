<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Paweł Jędrzejewski
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\Bundle\CoreBundle\Twig;

use Sylius\Component\Channel\Model\ChannelInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\UrlHelper;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Builds absolute links for e-mails without trusting the request's Host header.
 *
 * When the channel has no hostname configured, the request host is only used if trusted hosts
 * are configured (framework.trusted_hosts); otherwise a relative path is returned. Outside of a request
 * (console, Messenger worker) the router request context is used, as before.
 */
final class ChannelUrlExtension extends AbstractExtension
{
    private UrlHelper $urlHelper;

    private RequestStack $requestStack;

    public function __construct(UrlHelper $urlHelper, RequestStack $requestStack)
    {
        $this->urlHelper = $urlHelper;
        $this->requestStack = $requestStack;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('sylius_channel_url', [$this, 'generateChannelUrl']),
        ];
    }

    public function generateChannelUrl(string $path, ?ChannelInterface $channel = null): string
    {
        if (null !== $channel && null !== $channel->getHostname()) {
            return 'http://' . $channel->getHostname() . $path;
        }

        if ($this->hasMainRequest() && [] === Request::getTrustedHosts()) {
            return $path;
        }

        return $this->urlHelper->getAbsoluteUrl($path);
    }

    private function hasMainRequest(): bool
    {
        /** @psalm-suppress DeprecatedMethod */
        $mainRequest = method_exists($this->requestStack, 'getMainRequest')
            ? $this->requestStack->getMainRequest()
            : $this->requestStack->getMasterRequest();

        return null !== $mainRequest;
    }
}
