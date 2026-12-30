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

namespace Sylius\Bundle\PaymentBundle\Doctrine\ORM;

class_exists(\Sylius\Payment\Doctrine\ORM\PaymentRequestRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Payment\Doctrine\ORM\PaymentRequestRepository" instead.
     *
     * @template T of \Sylius\Payment\Model\PaymentRequestInterface
     *
     * @extends \Sylius\Payment\Doctrine\ORM\PaymentRequestRepository<T>
     */
    class PaymentRequestRepository extends \Sylius\Payment\Doctrine\ORM\PaymentRequestRepository
    {
    }
}
