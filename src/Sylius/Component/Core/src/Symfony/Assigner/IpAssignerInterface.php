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

namespace Sylius\Core\Symfony\Assigner;

use Sylius\Core\Model\OrderInterface;
use Symfony\Component\HttpFoundation\Request;

interface IpAssignerInterface
{
    public function assign(OrderInterface $order, Request $request): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Assigner\IpAssignerInterface::class, false)) {
    class_alias(IpAssignerInterface::class, \Sylius\Bundle\CoreBundle\Assigner\IpAssignerInterface::class);
}
