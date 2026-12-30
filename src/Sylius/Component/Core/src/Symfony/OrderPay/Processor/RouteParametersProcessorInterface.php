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

namespace Sylius\Core\Symfony\OrderPay\Processor;

use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

interface RouteParametersProcessorInterface
{
    /**
     * @param array<string, string|int|bool> $rawParameters
     * @param array<string, mixed> $context
     */
    public function process(
        string $route,
        array $rawParameters = [],
        int $referenceType = UrlGeneratorInterface::ABSOLUTE_PATH,
        array $context = [],
    ): string;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\OrderPay\Processor\RouteParametersProcessorInterface::class, false)) {
    class_alias(RouteParametersProcessorInterface::class, \Sylius\Bundle\CoreBundle\OrderPay\Processor\RouteParametersProcessorInterface::class);
}
