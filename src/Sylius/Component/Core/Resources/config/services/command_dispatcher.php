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

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Sylius\Core\CommandDispatcher\ResendOrderConfirmationEmailDispatcherInterface;
use Sylius\Core\CommandDispatcher\ResendShipmentConfirmationEmailDispatcherInterface;
use Sylius\Core\CommandDispatcher\ResetPasswordDispatcherInterface;
use Sylius\Core\Symfony\CommandDispatcher\ResendOrderConfirmationEmailDispatcher;
use Sylius\Core\Symfony\CommandDispatcher\ResendShipmentConfirmationEmailDispatcher;
use Sylius\Core\Symfony\CommandDispatcher\ResetPasswordDispatcher;

return static function (ContainerConfigurator $container) {
    $services = $container->services();

    $services
        ->set('sylius.command_dispatcher.resend_order_confirmation_email', ResendOrderConfirmationEmailDispatcher::class)
        ->args([service('sylius.command_bus')])
    ;
    $services->alias(ResendOrderConfirmationEmailDispatcherInterface::class, 'sylius.command_dispatcher.resend_order_confirmation_email');

    $services
        ->set('sylius.command_dispatcher.resend_shipment_confirmation_email', ResendShipmentConfirmationEmailDispatcher::class)
        ->args([service('sylius.command_bus')])
    ;
    $services->alias(ResendShipmentConfirmationEmailDispatcherInterface::class, 'sylius.command_dispatcher.resend_shipment_confirmation_email');

    $services
        ->set('sylius.command_dispatcher.reset_password', ResetPasswordDispatcher::class)
        ->args([service('sylius.command_bus')])
    ;
    $services->alias(ResetPasswordDispatcherInterface::class, 'sylius.command_dispatcher.reset_password');
};
