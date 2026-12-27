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

namespace Tests\Sylius\Bundle\ShopBundle\EventListener;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\ShopBundle\EventListener\NonChannelLocaleListener;
use Sylius\Component\Locale\Provider\LocaleProviderInterface;
use Symfony\Bundle\SecurityBundle\Security\FirewallConfig;
use Symfony\Bundle\SecurityBundle\Security\FirewallMap;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\Routing\RouterInterface;

#[AllowMockObjectsWithoutExpectations]
final class NonChannelLocaleListenerTest extends TestCase
{
    private MockObject&RouterInterface $router;

    private LocaleProviderInterface&MockObject $localeProvider;

    private FirewallMap&MockObject $firewallMap;

    private NonChannelLocaleListener $nonChannelLocaleListener;

    protected function setUp(): void
    {
        $this->router = $this->createMock(RouterInterface::class);
        $this->localeProvider = $this->createMock(LocaleProviderInterface::class);
        $this->firewallMap = $this->createMock(FirewallMap::class);

        $this->nonChannelLocaleListener = new NonChannelLocaleListener(
            $this->router,
            $this->localeProvider,
            $this->firewallMap,
            ['shop'],
        );
    }

    public function testItThrowsExceptionOnInstantiationWithNoFirewallNames(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new NonChannelLocaleListener(
            $this->router,
            $this->localeProvider,
            $this->firewallMap,
            [],
        );
    }

    public function testItThrowsExceptionOnInstantiationWithNonStringFirewallNames(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new NonChannelLocaleListener(
            $this->router,
            $this->localeProvider,
            $this->firewallMap,
            [new \DateTime(), 1, 5.0],
        );
    }

    public function testItDoesNothingIfNotMainRequest(): void
    {
        $event = $this->createMock(RequestEvent::class);
        $event->expects($this->once())->method('isMainRequest')->willReturn(false);

        $event->expects($this->never())->method('getRequest');
        $this->firewallMap->expects($this->never())->method('getFirewallConfig');
        $this->localeProvider->expects($this->never())->method('getAvailableLocalesCodes');

        $this->nonChannelLocaleListener->restrictRequestLocale($event);
    }

    public function testItDoesNothingIfRequestBehindNoFirewall(): void
    {
        $request = new Request(attributes: ['_locale' => 'en']);
        $event = $this->createMock(RequestEvent::class);

        $event->expects($this->once())->method('isMainRequest')->willReturn(true);
        $event->expects($this->once())->method('getRequest')->willReturn($request);

        $this->firewallMap->expects($this->once())->method('getFirewallConfig')->with($request)->willReturn(null);
        $this->localeProvider->expects($this->never())->method('getAvailableLocalesCodes');

        $this->nonChannelLocaleListener->restrictRequestLocale($event);
    }

    public function testItDoesNothingIfFirewallNotInAllowedList(): void
    {
        $request = new Request(attributes: ['_locale' => 'en']);
        $event = $this->createMock(RequestEvent::class);

        $event->expects($this->once())->method('isMainRequest')->willReturn(true);
        $event->expects($this->once())->method('getRequest')->willReturn($request);

        $this->firewallMap
            ->expects($this->once())
            ->method('getFirewallConfig')
            ->with($request)
            ->willReturn(new FirewallConfig('lalaland', 'mock'))
        ;

        $this->localeProvider->expects($this->never())->method('getAvailableLocalesCodes');

        $this->nonChannelLocaleListener->restrictRequestLocale($event);
    }

    public function testItDoesNothingIfRequestLocaleIsInProvider(): void
    {
        $request = new Request(attributes: ['_locale' => 'en']);
        $request->setLocale('en');
        $event = $this->createMock(RequestEvent::class);

        $event->expects($this->once())->method('isMainRequest')->willReturn(true);
        $event->expects($this->once())->method('getRequest')->willReturn($request);

        $firewallConfig = new FirewallConfig('shop', 'mock');
        $this->firewallMap
            ->expects($this->once())
            ->method('getFirewallConfig')
            ->with($request)
            ->willReturn($firewallConfig)
        ;

        $this->localeProvider->expects($this->once())->method('getAvailableLocalesCodes')->willReturn(['en', 'ga_IE']);

        $this->nonChannelLocaleListener->restrictRequestLocale($event);
    }

    public function testItRedirectsToDefaultLocaleIfRequestLocaleNotInProvider(): void
    {
        $request = new Request(attributes: ['_locale' => 'en']);
        $request->setLocale('en');
        $event = $this->createMock(RequestEvent::class);

        $event->expects($this->once())->method('isMainRequest')->willReturn(true);
        $event->expects($this->once())->method('getRequest')->willReturn($request);

        $firewallConfig = new FirewallConfig('shop', 'mock');
        $this->firewallMap
            ->expects($this->once())
            ->method('getFirewallConfig')
            ->with($request)
            ->willReturn($firewallConfig)
        ;

        $this->localeProvider->expects($this->once())->method('getAvailableLocalesCodes')->willReturn(['ga', 'ga_IE']);
        $this->localeProvider->expects($this->once())->method('getDefaultLocaleCode')->willReturn('ga');

        $this->router
            ->expects($this->once())
            ->method('generate')
            ->with('sylius_shop_homepage', ['_locale' => 'ga'])
            ->willReturn('/ga/')
        ;

        $event
            ->expects($this->once())
            ->method('setResponse')
            ->with($this->callback(function ($response): bool {
                $this->assertInstanceOf(RedirectResponse::class, $response);
                $this->assertSame('/ga/', $response->getTargetUrl());
                return true;
            }))
        ;

        $this->nonChannelLocaleListener->restrictRequestLocale($event);
    }

    public function testItDoesNothingIfRequestAttributesHasNoLocale(): void
    {
        $request = new Request();
        $event = $this->createMock(RequestEvent::class);

        $event->expects($this->once())->method('isMainRequest')->willReturn(true);
        $event->expects($this->once())->method('getRequest')->willReturn($request);

        $this->firewallMap->expects($this->never())->method('getFirewallConfig');
        $event->expects($this->never())->method('setResponse');

        $this->nonChannelLocaleListener->restrictRequestLocale($event);
    }
}
