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

namespace Sylius\Addressing\Checker;

use Sylius\Addressing\Model\ZoneInterface;
use Sylius\Addressing\Model\ZoneMemberInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

final class ZoneDeletionChecker implements ZoneDeletionCheckerInterface
{
    /** @param RepositoryInterface<ZoneMemberInterface> $zoneMemberRepository */
    public function __construct(private RepositoryInterface $zoneMemberRepository)
    {
    }

    public function isDeletable(ZoneInterface $zone): bool
    {
        $zoneMember = $this->zoneMemberRepository->findOneBy(['code' => $zone->getCode()]);

        return null === $zoneMember;
    }
}

if (!class_exists(\Sylius\Component\Addressing\Checker\ZoneDeletionChecker::class, false)) {
    class_alias(ZoneDeletionChecker::class, \Sylius\Component\Addressing\Checker\ZoneDeletionChecker::class);
}
