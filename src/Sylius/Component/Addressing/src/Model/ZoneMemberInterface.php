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

namespace Sylius\Addressing\Model;

use Sylius\Resource\Model\CodeAwareInterface;
use Sylius\Resource\Model\ResourceInterface;

interface ZoneMemberInterface extends ResourceInterface, CodeAwareInterface
{
    public function getBelongsTo(): ?ZoneInterface;

    public function setBelongsTo(?ZoneInterface $belongsTo): void;
}

if (!interface_exists(\Sylius\Component\Addressing\Model\ZoneMemberInterface::class, false)) {
    class_alias(ZoneMemberInterface::class, \Sylius\Component\Addressing\Model\ZoneMemberInterface::class);
}
