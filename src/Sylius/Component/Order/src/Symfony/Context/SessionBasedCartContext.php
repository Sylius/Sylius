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

namespace Sylius\Order\Symfony\Context;

use Sylius\Order\Context\CartContextInterface;
use Sylius\Order\Context\CartNotFoundException;
use Sylius\Order\Model\OrderInterface;
use Sylius\Order\Repository\OrderRepositoryInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class SessionBasedCartContext implements CartContextInterface
{
    public function __construct(
        private SessionInterface $session,
        private string $sessionKeyName,
        private OrderRepositoryInterface $orderRepository,
    ) {
    }

    public function getCart(): OrderInterface
    {
        if (!$this->session->has($this->sessionKeyName)) {
            throw new CartNotFoundException('Sylius was not able to find the cart in session');
        }

        $cart = $this->orderRepository->findCartById($this->session->get($this->sessionKeyName));

        if (null === $cart) {
            $this->session->remove($this->sessionKeyName);

            throw new CartNotFoundException('Sylius was not able to find the cart in session');
        }

        return $cart;
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\Context\SessionBasedCartContext::class, false)) {
    class_alias(SessionBasedCartContext::class, \Sylius\Bundle\OrderBundle\Context\SessionBasedCartContext::class);
}
