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

namespace Sylius\Core\Symfony\OrderPay\Controller;

use LogicException;
use Sylius\Component\Order\Repository\OrderRepositoryInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Symfony\OrderPay\Provider\AfterPayResponseProviderInterface;
use Sylius\Core\Symfony\OrderPay\Provider\PayResponseProviderInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class OrderPayController
{
    /**
     * @param OrderRepositoryInterface<OrderInterface> $orderRepository
     * @param iterable<PayResponseProviderInterface> $payResponseProviders
     * @param iterable<AfterPayResponseProviderInterface> $afterPayResponseProviders
     */
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private iterable $payResponseProviders,
        private iterable $afterPayResponseProviders,
    ) {
    }

    public function payAction(Request $request, string $tokenValue): Response
    {
        /** @var OrderInterface|null $order */
        $order = $this->orderRepository->findOneByTokenValue($tokenValue);

        if (null === $order) {
            throw new NotFoundHttpException(sprintf('Order with token "%s" does not exist.', $tokenValue));
        }

        $request->getSession()->set('sylius_order_id', $order->getId());

        foreach ($this->payResponseProviders as $provider) {
            if ($provider->supports($request, $order)) {
                return $provider->getResponse($request, $order);
            }
        }

        throw new LogicException(sprintf('No "pay response provider" available for order (id %s).', $order->getId()));
    }

    public function afterPayAction(Request $request): Response
    {
        foreach ($this->afterPayResponseProviders as $provider) {
            if ($provider->supports($request)) {
                return $provider->getResponse($request);
            }
        }

        throw new LogicException('No "after pay response provider" available.');
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\OrderPay\Controller\OrderPayController::class, false)) {
    class_alias(OrderPayController::class, \Sylius\Bundle\CoreBundle\OrderPay\Controller\OrderPayController::class);
}
