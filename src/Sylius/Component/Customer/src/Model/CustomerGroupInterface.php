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

namespace Sylius\Customer\Model;

use Sylius\Resource\Model\CodeAwareInterface;
use Sylius\Resource\Model\ResourceInterface;

interface CustomerGroupInterface extends ResourceInterface, CodeAwareInterface
{
    public function getName(): ?string;

    public function setName(?string $name): void;
}

if (!interface_exists(\Sylius\Component\Customer\Model\CustomerGroupInterface::class, false)) {
    class_alias(CustomerGroupInterface::class, \Sylius\Component\Customer\Model\CustomerGroupInterface::class);
}
