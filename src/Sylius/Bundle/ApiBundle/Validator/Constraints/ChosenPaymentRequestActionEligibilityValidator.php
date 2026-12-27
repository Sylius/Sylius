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

namespace Sylius\Bundle\ApiBundle\Validator\Constraints;

use Sylius\Bundle\ApiBundle\Command\Payment\AddPaymentRequest;
use Sylius\Bundle\PaymentBundle\CommandProvider\ServiceProviderAwareCommandProviderInterface;
use Sylius\Bundle\PaymentBundle\Provider\GatewayFactoryNameProviderInterface;
use Sylius\Component\Core\Model\PaymentInterface;
use Sylius\Component\Core\Model\PaymentMethodInterface;
use Sylius\Component\Core\Repository\PaymentMethodRepositoryInterface;
use Sylius\Component\Core\Repository\PaymentRepositoryInterface;
use Sylius\Component\Payment\Model\PaymentRequestInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Webmozart\Assert\Assert;

/** @experimental */
final class ChosenPaymentRequestActionEligibilityValidator extends ConstraintValidator
{
    private const NEW_PAYMENT_ONLY_ACTIONS = [
        PaymentRequestInterface::ACTION_CAPTURE,
        PaymentRequestInterface::ACTION_AUTHORIZE,
    ];

    /**
     * @param PaymentMethodRepositoryInterface<PaymentMethodInterface> $paymentMethodRepository
     * @param list<string> $shopAllowedActions
     * @param PaymentRepositoryInterface<PaymentInterface>|null $paymentRepository
     */
    public function __construct(
        private PaymentMethodRepositoryInterface $paymentMethodRepository,
        private ServiceProviderAwareCommandProviderInterface $gatewayFactoryCommandProvider,
        private GatewayFactoryNameProviderInterface $gatewayFactoryNameProvider,
        private array $shopAllowedActions = [],
        private ?PaymentRepositoryInterface $paymentRepository = null,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        Assert::isInstanceOf($value, AddPaymentRequest::class);

        /** @var ChosenPaymentRequestActionEligibility $constraint */
        Assert::isInstanceOf($constraint, ChosenPaymentRequestActionEligibility::class);

        if (null === $value->action) {
            return;
        }

        if (!in_array($value->action, $this->shopAllowedActions, true)) {
            $this->context->addViolation($constraint->notAllowed, ['%action%' => $value->action]);

            return;
        }

        if (null !== $this->paymentRepository && in_array($value->action, self::NEW_PAYMENT_ONLY_ACTIONS, true)) {
            $payment = $this->paymentRepository->findOneByOrderToken($value->paymentId, $value->orderTokenValue);
            if (null !== $payment && PaymentInterface::STATE_NEW !== $payment->getState()) {
                $this->context->addViolation($constraint->invalidPaymentState, ['%action%' => $value->action]);

                return;
            }
        }

        /** @var PaymentMethodInterface|null $paymentMethod */
        $paymentMethod = $this->paymentMethodRepository->findOneBy(['code' => $value->paymentMethodCode]);
        if ($paymentMethod?->getGatewayConfig() === null) {
            $this->context->addViolation($constraint->notExist, ['%code%' => $value->paymentMethodCode]);

            return;
        }

        $factoryName = $this->gatewayFactoryNameProvider->provide($paymentMethod);
        $gatewayFactoryCommandProvider = $this->gatewayFactoryCommandProvider->getCommandProvider($factoryName);
        if (null === $gatewayFactoryCommandProvider) {
            $this->context->addViolation($constraint->notAvailable, [
                '%code%' => $value->paymentMethodCode,
                '%id%' => $value->paymentId,
            ]);
        }

        if (false === $gatewayFactoryCommandProvider instanceof ServiceProviderAwareCommandProviderInterface) {
            return;
        }

        $actionsCommandProvider = $gatewayFactoryCommandProvider->getCommandProvider($value->action);
        if (null !== $actionsCommandProvider) {
            return;
        }

        $this->context->addViolation($constraint->notAvailable, [
            '%code%' => $value->paymentMethodCode,
            '%id%' => $value->paymentId,
        ]);
    }
}
