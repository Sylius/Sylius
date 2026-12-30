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

namespace Sylius\Addressing\Factory;

use Sylius\Addressing\Model\ZoneInterface;
use Sylius\Addressing\Model\ZoneMemberInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of ZoneInterface
 *
 * @implements ZoneFactoryInterface<T>
 */
final class ZoneFactory implements ZoneFactoryInterface
{
    /**
     * @param FactoryInterface<T> $factory
     * @param FactoryInterface<ZoneMemberInterface> $zoneMemberFactory
     */
    public function __construct(
        private FactoryInterface $factory,
        private FactoryInterface $zoneMemberFactory,
    ) {
    }

    public function createNew(): ZoneInterface
    {
        return $this->factory->createNew();
    }

    public function createTyped(string $type): ZoneInterface
    {
        /** @var ZoneInterface $zone */
        $zone = $this->createNew();
        $zone->setType($type);

        return $zone;
    }

    public function createWithMembers(array $membersCodes): ZoneInterface
    {
        /** @var ZoneInterface $zone */
        $zone = $this->createNew();
        foreach ($membersCodes as $memberCode) {
            /** @var ZoneMemberInterface $zoneMember */
            $zoneMember = $this->zoneMemberFactory->createNew();
            $zoneMember->setCode($memberCode);

            $zone->addMember($zoneMember);
        }

        return $zone;
    }
}

if (!class_exists(\Sylius\Component\Addressing\Factory\ZoneFactory::class, false)) {
    class_alias(ZoneFactory::class, \Sylius\Component\Addressing\Factory\ZoneFactory::class);
}
