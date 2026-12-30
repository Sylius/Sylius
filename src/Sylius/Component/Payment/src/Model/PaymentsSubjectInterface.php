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

namespace Sylius\Payment\Model;

use Doctrine\Common\Collections\Collection;

interface PaymentsSubjectInterface
{
    /**
     * @return Collection<array-key, PaymentInterface>
     */
    public function getPayments(): Collection;

    public function hasPayments(): bool;

    public function addPayment(PaymentInterface $payment): void;

    public function removePayment(PaymentInterface $payment): void;

    public function hasPayment(PaymentInterface $payment): bool;
}

if (!interface_exists(\Sylius\Component\Payment\Model\PaymentsSubjectInterface::class, false)) {
    class_alias(PaymentsSubjectInterface::class, \Sylius\Component\Payment\Model\PaymentsSubjectInterface::class);
}
