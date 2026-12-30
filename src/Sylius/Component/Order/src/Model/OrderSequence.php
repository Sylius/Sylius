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

namespace Sylius\Order\Model;

class OrderSequence implements OrderSequenceInterface
{
    /** @var mixed */
    protected $id;

    /** @var int */
    protected $index = 0;

    public function getId()
    {
        return $this->id;
    }

    public function getIndex(): int
    {
        return $this->index;
    }

    public function incrementIndex(): void
    {
        ++$this->index;
    }
}

if (!class_exists(\Sylius\Component\Order\Model\OrderSequence::class, false)) {
    class_alias(OrderSequence::class, \Sylius\Component\Order\Model\OrderSequence::class);
}
