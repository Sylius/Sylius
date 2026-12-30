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

namespace Sylius\Core\Model;

use Sylius\Component\Order\Model\OrderSequence as BaseOrderSequence;

class OrderSequence extends BaseOrderSequence implements OrderSequenceInterface
{
    /** @var int */
    protected $version = 1;

    public function getVersion(): ?int
    {
        return $this->version;
    }

    public function setVersion(?int $version): void
    {
        $this->version = $version;
    }
}

if (!class_exists(\Sylius\Component\Core\Model\OrderSequence::class, false)) {
    class_alias(OrderSequence::class, \Sylius\Component\Core\Model\OrderSequence::class);
}
