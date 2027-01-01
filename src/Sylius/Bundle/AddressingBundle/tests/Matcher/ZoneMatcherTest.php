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

namespace Tests\Sylius\Bundle\AddressingBundle\Matcher;

use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Doctrine\ORM\EntityManagerInterface;
use Fidry\AliceDataFixtures\LoaderInterface;
use Fidry\AliceDataFixtures\Persistence\PurgeMode;
use PHPUnit\Framework\Attributes\Test;
use Sylius\Component\Addressing\Model\Address;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class ZoneMatcherTest extends KernelTestCase
{
    protected function setUp(): void
    {
        $this->loadFixtures();
    }

    #[Test]
    public function it_matches_all_zones_with_their_parents(): void
    {
        $address = new Address();
        $address->setCountryCode('PL');
        $address->setProvinceCode('MA');

        $zoneMatcher = self::getContainer()->get('sylius.matcher.zone');
        $matchedZones = [];

        foreach ($zoneMatcher->matchAll($address) as $zone) {
            $matchedZones[$zone->getCode()] = $zone;
        }

        $this->assertCount(4, $matchedZones);
        $this->assertArrayHasKey('EU', $matchedZones);
        $this->assertArrayHasKey('VISEGRAD_GROUP', $matchedZones);
        $this->assertArrayHasKey('PL', $matchedZones);
        $this->assertArrayHasKey('NATO', $matchedZones);
    }

    #[Test]
    public function it_matches_all_zones_with_their_parents_with_restricting_by_scope(): void
    {
        $address = new Address();
        $address->setCountryCode('PL');
        $address->setProvinceCode('MA');

        $zoneMatcher = self::getContainer()->get('sylius.matcher.zone');
        $matchedZones = [];

        foreach ($zoneMatcher->matchAll($address, 'shipping') as $zone) {
            $matchedZones[$zone->getCode()] = $zone;
        }

        $this->assertCount(3, $matchedZones);
        $this->assertArrayHasKey('NATO', $matchedZones);
        $this->assertArrayHasKey('PL', $matchedZones);
        $this->assertArrayHasKey('VISEGRAD_GROUP', $matchedZones);
    }

    #[Test]
    public function it_matches_a_zone_consisting_of_zones_with_another_scope(): void
    {
        $address = new Address();
        $address->setCountryCode('DE');

        $zoneMatcher = self::getContainer()->get('sylius.matcher.zone');

        $this->assertSame('DE_SHIPPING', $zoneMatcher->match($address, 'shipping')?->getCode());
        $this->assertSame('DACH_TAX', $zoneMatcher->match($address, 'tax')?->getCode());
        $this->assertNull($zoneMatcher->match($address, 'custom'));
    }

    private function loadFixtures(): void
    {
        /** @var LoaderInterface $fixtureLoader */
        $fixtureLoader = self::getContainer()->get('fidry_alice_data_fixtures.loader.doctrine');

        /** @var EntityManagerInterface $manager */
        $manager = self::getContainer()->get('doctrine.orm.default_entity_manager');

        (new ORMPurger($manager))->purge();

        $fixtureLoader->load([
            __DIR__ . '/ZoneMatcherTest/fixtures.yaml',
        ], [], [], PurgeMode::createDeleteMode());
    }
}
