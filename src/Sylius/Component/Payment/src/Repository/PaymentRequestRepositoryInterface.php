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

namespace Sylius\Payment\Repository;

use Doctrine\ORM\QueryBuilder;
use Sylius\Payment\Model\PaymentInterface;
use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Payment\Model\PaymentRequestInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of PaymentRequestInterface
 *
 * @extends RepositoryInterface<T>
 */
interface PaymentRequestRepositoryInterface extends RepositoryInterface
{
    public function findOneByPaymentId(mixed $hash, mixed $paymentId): ?PaymentRequestInterface;

    public function createQueryBuilderForPayment(string $paymentId): QueryBuilder;

    public function duplicateExists(PaymentRequestInterface $paymentRequest): bool;

    /**
     * @param array<string> $states
     *
     * @return array<PaymentRequestInterface>
     */
    public function findByPaymentIdAndStates(mixed $paymentId, array $states): array;

    public function findOneByActionPaymentAndMethod(
        string $action,
        PaymentInterface $payment,
        PaymentMethodInterface $paymentMethod,
    ): ?PaymentRequestInterface;
}

if (!interface_exists(\Sylius\Component\Payment\Repository\PaymentRequestRepositoryInterface::class, false)) {
    class_alias(PaymentRequestRepositoryInterface::class, \Sylius\Component\Payment\Repository\PaymentRequestRepositoryInterface::class);
}
