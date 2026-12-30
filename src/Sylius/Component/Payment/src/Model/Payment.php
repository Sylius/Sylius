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

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Sylius\Resource\Model\TimestampableTrait;

class Payment implements PaymentInterface
{
    use TimestampableTrait;

    /** @var mixed */
    protected $id;

    /** @var PaymentMethodInterface|null */
    protected $method;

    /** @var string|null */
    protected $currencyCode;

    /** @var int */
    protected $amount = 0;

    /** @var string|null */
    protected $state = PaymentInterface::STATE_CART;

    /** @var mixed[] */
    protected $details = [];

    /** @var Collection<array-key, PaymentRequestInterface> */
    protected Collection $paymentRequests;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->paymentRequests = new ArrayCollection();
    }

    public function getId()
    {
        return $this->id;
    }

    public function getMethod(): ?PaymentMethodInterface
    {
        return $this->method;
    }

    public function setMethod(?PaymentMethodInterface $method): void
    {
        $this->method = $method;
    }

    public function getCurrencyCode(): ?string
    {
        return $this->currencyCode;
    }

    public function setCurrencyCode(string $currencyCode): void
    {
        $this->currencyCode = $currencyCode;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function setAmount(int $amount): void
    {
        $this->amount = $amount;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(string $state): void
    {
        $this->state = $state;
    }

    public function getDetails(): array
    {
        return $this->details;
    }

    public function setDetails(array $details): void
    {
        $this->details = $details;
    }

    public function getPaymentRequests(): Collection
    {
        return $this->paymentRequests;
    }
}

if (!class_exists(\Sylius\Component\Payment\Model\Payment::class, false)) {
    class_alias(Payment::class, \Sylius\Component\Payment\Model\Payment::class);
}
