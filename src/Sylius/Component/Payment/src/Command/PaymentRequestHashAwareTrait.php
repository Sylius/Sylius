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

namespace Sylius\Payment\Command;

trait PaymentRequestHashAwareTrait
{
    protected ?string $hash;

    public function getHash(): string
    {
        return $this->hash;
    }

    public function setHash(string $hash): void
    {
        $this->hash = $hash;
    }
}

if (!trait_exists(\Sylius\Bundle\PaymentBundle\Command\PaymentRequestHashAwareTrait::class, false)) {
    class_alias(PaymentRequestHashAwareTrait::class, \Sylius\Bundle\PaymentBundle\Command\PaymentRequestHashAwareTrait::class);
}
