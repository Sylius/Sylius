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

namespace Sylius\Tests\Functional\Bundles\ShopBundle\Grid\Account;

use PHPUnit\Framework\Attributes\Test;
use Sylius\Bundle\ShopBundle\Grid\Account\OrderGridInterface;
use Sylius\Component\Core\Model\Order;
use Sylius\Component\Grid\Parameters;
use Sylius\Component\Grid\Provider\GridProviderInterface;
use Sylius\Component\Grid\View\GridView;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Translation\LocaleSwitcher;
use Twig\Extension\CoreExtension;

final class OrderGridTest extends KernelTestCase
{
    #[Test]
    public function it_displays_the_checkout_date_in_the_storefront_locale_and_time_zone(): void
    {
        $container = self::getContainer();
        $container->get('twig')->getExtension(CoreExtension::class)->setTimezone('America/New_York');

        $order = new Order();
        $order->setCheckoutCompletedAt(new \DateTimeImmutable('2024-01-16 01:00:00 UTC'));
        $grid = $container->get(GridProviderInterface::class)->get(OrderGridInterface::NAME);
        $view = new GridView([$order], $grid, new Parameters());

        $date = $container->get(LocaleSwitcher::class)->runWithLocale(
            'fr_FR',
            static fn (): string => $container->get('sylius.grid.renderer')->renderField($view, $grid->getField('checkoutCompletedAt'), $order),
        );

        self::assertSame('15 janv. 2024', trim($date));
    }
}
