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

namespace Sylius\Bundle\CoreBundle\Tests\Twig;

use PHPUnit\Framework\TestCase;
use Sylius\Bundle\CoreBundle\Twig\ChannelUrlExtension;
use Sylius\Component\Channel\Model\Channel;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\UrlHelper;
use Symfony\Component\Routing\RequestContext;

final class ChannelUrlExtensionTest extends TestCase
{
    protected function tearDown(): void
    {
        Request::setTrustedHosts([]);

        parent::tearDown();
    }

    /** @test */
    public function it_generates_url_with_channel_hostname(): void
    {
        $stack = $this->createRequestStack('https://evil.example.com');
        $channel = new Channel();
        $channel->setHostname('example.com');

        $extension = new ChannelUrlExtension(new UrlHelper($stack), $stack);

        self::assertSame('http://example.com/en_US/password-reset/token', $extension->generateChannelUrl('/en_US/password-reset/token', $channel));
    }

    /** @test */
    public function it_uses_request_host_when_channel_has_no_hostname_and_trusted_hosts_are_configured(): void
    {
        Request::setTrustedHosts(['^shop\.example\.com$']);
        $stack = $this->createRequestStack('https://shop.example.com');

        $extension = new ChannelUrlExtension(new UrlHelper($stack), $stack);

        self::assertSame('https://shop.example.com/en_US/password-reset/token', $extension->generateChannelUrl('/en_US/password-reset/token', new Channel()));
    }

    /** @test */
    public function it_returns_relative_path_when_trusted_hosts_are_not_configured(): void
    {
        $stack = $this->createRequestStack('https://evil.example.com');

        $extension = new ChannelUrlExtension(new UrlHelper($stack), $stack);

        self::assertSame('/en_US/password-reset/token', $extension->generateChannelUrl('/en_US/password-reset/token', new Channel()));
    }

    /** @test */
    public function it_uses_router_request_context_when_there_is_no_main_request(): void
    {
        $stack = new RequestStack();

        $extension = new ChannelUrlExtension(new UrlHelper($stack, new RequestContext('', 'GET', 'configured.example.com', 'https')), $stack);

        self::assertSame('https://configured.example.com/en_US/password-reset/token', $extension->generateChannelUrl('/en_US/password-reset/token', new Channel()));
    }

    private function createRequestStack(string $uri): RequestStack
    {
        $stack = new RequestStack();
        $stack->push(Request::create($uri));

        return $stack;
    }
}
